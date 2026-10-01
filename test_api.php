<?php

// Test Script to verify the Mock API
// Run this script from the command line: php test_api.php
// OR open it in your browser: http://localhost/telco-sample-api/test_api.php

$baseUrl = "http://localhost/telco-sample-api";

echo "Testing SMS Send...\n";
$smsResponse = makeRequest($baseUrl . "/sms/send", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "message" => "Test Message",
    "destinationAddresses" => ["tel:94771234567"],
    "sourceAddress" => "TestSrc"
]);
print_r($smsResponse);
echo "\n------------------------------------------------\n";

echo "Testing OTP Request...\n";
$otpRequestResponse = makeRequest($baseUrl . "/otp/request", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "subscriberId" => "tel:94771234567"
]);
print_r($otpRequestResponse);
echo "\n------------------------------------------------\n";

if (isset($otpRequestResponse['referenceNo'])) {
    $refNo = $otpRequestResponse['referenceNo'];
    echo "Testing OTP Verify (using Ref No: $refNo)...\n";
    $otpVerifyResponse = makeRequest($baseUrl . "/otp/verify", [
        "applicationId" => "APP_TEST",
        "password" => "pass123",
        "referenceNo" => $refNo,
        "otp" => "123456"
    ]);
    print_r($otpVerifyResponse);
} else {
    echo "Skipping OTP Verify due to failed OTP Request.\n";
}

echo "\n------------------------------------------------\n";
echo "Testing User Subscription (Subscribe)...\n";
$subResponse = makeRequest($baseUrl . "/subscription/send", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "subscriberId" => "tel:94771234567",
    "action" => "1"
]);
print_r($subResponse);

echo "\nTesting Subscriber Status...\n";
$statusResponse = makeRequest($baseUrl . "/subscription/getStatus", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "subscriberId" => "tel:94771234567"
]);
print_r($statusResponse);

echo "\nTesting Base Size...\n";
$baseSizeResponse = makeRequest($baseUrl . "/subscription/query-base", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
]);
print_r($baseSizeResponse);

echo "\nTesting Get Subscriber List (Page 1)...\n";
$subListResponse = makeRequest($baseUrl . "/subscription/getSubscriberList", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "version" => "1.0",
    "requestPage" => 1
]);
print_r($subListResponse);

echo "\nTesting Get Subscriber List (Out of bounds Page 4 -> S1001)...\n";
$emptySubListResponse = makeRequest($baseUrl . "/subscription/getSubscriberList", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "version" => "1.0",
    "requestPage" => 4
]);
print_r($emptySubListResponse);

echo "\nTesting Get Subscriber List (Invalid Page 0 -> E1106)...\n";
$invalidSubListResponse = makeRequest($baseUrl . "/subscription/getSubscriberList", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "version" => "1.0",
    "requestPage" => 0
]);
print_r($invalidSubListResponse);

function makeRequest($url, $payload)
{
    $ch = curl_init($url);
    $jsonData = json_encode($payload);

    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        return ['error' => 'Curl error: ' . curl_error($ch)];
    }
    curl_close($ch);

    if ($httpCode != 200) {
        return ['error' => "HTTP Error: $httpCode", 'body' => $result];
    }

    return json_decode($result, true) ?: $result;
}
