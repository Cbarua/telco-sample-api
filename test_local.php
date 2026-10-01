<?php

// Test script for local PHP server (php -S localhost:8080 index.php)
$baseUrl = "http://localhost:8080";

echo "Testing SMS Send...\n";
$smsResponse = makeRequest($baseUrl . "/sms/send", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "message" => "Test Message",
    "destinationAddresses" => ["tel:94771234567"],
    "sourceAddress" => "TestSrc"
]);
print_r($smsResponse);

echo "\nTesting OTP Request...\n";
$otpRequestResponse = makeRequest($baseUrl . "/otp/request", [
    "applicationId" => "APP_TEST",
    "password" => "pass123",
    "subscriberId" => "tel:94771234567"
]);
print_r($otpRequestResponse);

if (isset($otpRequestResponse['referenceNo'])) {
    $refNo = $otpRequestResponse['referenceNo'];
    echo "\nTesting OTP Verify (Ref: $refNo)...\n";
    $otpVerifyResponse = makeRequest($baseUrl . "/otp/verify", [
        "applicationId" => "APP_TEST",
        "password" => "pass123",
        "referenceNo" => $refNo,
        "otp" => "123456"
    ]);
    print_r($otpVerifyResponse);
}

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
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true) ?: $result;
}
