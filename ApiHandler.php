<?php

class ApiHandler
{

    public function handleSmsSend(array $data)
    {
        // Basic Validation
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['message']) || !isset($data['destinationAddresses'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        $destinationResponses = [];
        $requestId = $this->generateId();
        $timestamp = date("YmdHis");

        foreach ($data['destinationAddresses'] as $address) {
            $destinationResponses[] = [
                "timeStamp" => $timestamp,
                "address" => $address,
                "messageId" => $requestId, // Using generated ID as messageID for simplicity
                "statusCode" => "S1000",
                "statusDetail" => "Success"
            ];
        }

        return [
            "version" => "1.0",
            "requestId" => $requestId,
            "destinationResponses" => $destinationResponses,
            "statusCode" => "S1000",
            "statusDetail" => "Success."
        ];
    }

    public function handleUssd(array $data) {
        
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['destinationAddress']) || !isset($data['message']) || !isset($data['sessionId'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        // Set to true to enable Tap Simulator, false to use mock response
        $isTapSimualatorEnabled = getenv('TAP_SIMULATOR_ENABLED') ?? false;

        if ($isTapSimualatorEnabled) {
            // Send the request to the Tap Simulator
            $url = getenv('TAP_SIMULATOR_URL') . "/ussd/send";
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Accept: application/json'
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set a timeout for the request
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // Set a connection timeout
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification for testing (not recommended for production)
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // Disable SSL host verification for testing (not recommended for production)
            
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                // Handle cURL error
                $error_msg = curl_error($ch);
                curl_close($ch);
                return $this->errorResponse("E1857", "Internal Server Error Occur: " . $error_msg);
            }

            $response = json_decode($response, true);
            return $response;
        }

        // Mock response for USSD
        return [
            "version" => "1.0",
            "requestId" => $this->generateId(10),
            "timeStamp" => date("YmdHis"),
            "statusCode" => "S1000",
            "statusDetail" => "Success."
        ];
    }

    public function handleOtpRequest(array $data)
    {
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['subscriberId'])) {
            return $this->errorResponse("E1856", "Invalid Request");
        }

        $subscriberId = $data['subscriberId'];
        // Logic to simulate OTP request
        // Magic numbers (Sri Lanka 0781234560-4, Bangladesh 01812345670-4) return errors:
        if (in_array($subscriberId, ['tel:94781234560', 'tel:8801812345670'], true)) {
            return $this->errorResponse("E1853", "Maximum number of OTP requests reached for [msisdn/sender ID]");
        } elseif (in_array($subscriberId, ['tel:94781234561', 'tel:8801812345671'], true)) {
            return $this->errorResponse("E1857", "Internal Server Error Occur");
        } elseif (in_array($subscriberId, ['tel:94781234562', 'tel:8801812345672'], true)) {
            return $this->errorResponse("E1301", "Requested ApplicationID is not allowed within the System for operator unknown");
        } elseif (in_array($subscriberId, ['tel:94781234563', 'tel:8801812345673'], true)) {
            return $this->errorResponse("E1351", "user already registered");
        } elseif (in_array($subscriberId, ['tel:94781234564', 'tel:8801812345674'], true)) {
            return $this->errorResponse("E1603", "temporary System Error occurred while delivering your request");
        } else {
            return [
                "version" => "1.0",
                "statusCode" => "S1000",
                "referenceNo" => $this->generateId(15),
                "statusDetail" => "Success"
            ];
        }
    }

    public function handleOtpVerify(array $data)
    {
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['referenceNo']) || !isset($data['otp'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        $otp = $data['otp'];
        // Logic to simulate verification
        // For testing, we can assume:
        if ($otp === '999999') {
            return [
                "version" => "1.0",
                "statusCode" => "S1000",
                "subscriptionStatus" => "REGISTERED",
                "statusDetail" => "Success",
                "subscriberId" => "tel:" . $this->generateRandomString(10), // Example Masked MSISDN
            ];
        } elseif ($otp === '111111') {
            return $this->errorResponse("E1851", "OTP request has being expired");
        } elseif ($otp === '222222') {
            return $this->errorResponse("E1852", "Maximum number of OTP attempts had reached");
        } elseif ($otp === '444444') {
            return $this->errorResponse("E1854", "Could not find OTP");
        } elseif ($otp === '555555') {
            return $this->errorResponse("E1855", "Invalid Reference Number");
        } elseif ($otp === '777777') {
            return $this->errorResponse("E1857", "Internal Server Error Occur");
        } else {
            return $this->errorResponse("E1850", "Invalid OTP");
        }
    }

    private function errorResponse(string $code, string $detail)
    {
        return [
            "version" => "1.0",
            "statusCode" => $code,
            "statusDetail" => $detail
        ];
    }

    private function generateId(int $length = 18)
    {
        $id = "";
        for ($i = 0; $i < $length; $i++) {
            $id .= mt_rand(0, 9);
        }
        return $id;
    }
    public function handleUserSubscription(array $data)
    {
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['subscriberId']) || !isset($data['action'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        $action = $data['action']; // 0 = unsubscribe, 1 = subscribe
        $status = ($action == "1") ? "REGISTERED" : "UNREGISTERED";

        return [
            "version" => "1.0",
            "statusCode" => "S1000",
            "statusDetail" => "Success",
            "subscriptionStatus" => $status
        ];
    }

    public function handleSubscriberStatus(array $data)
    {
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['subscriberId'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        $subscriberId = $data['subscriberId'];
        $status = "REGISTERED"; // Default status
        if ($subscriberId === 'tel:94781234560') {
            $status = "UNREGISTERED";
        }

        // Mock response: let's assume everyone is registered for simplicity, or random
        return [
            "version" => "1.0",
            "statusCode" => "S1000",
            "statusDetail" => "Request was successfully processed",
            "subscriptionStatus" => $status
        ];
    }

    public function handleBaseSize(array $data)
    {
        if (!isset($data['applicationId']) || !isset($data['password'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        return [
            "version" => "1.0",
            "baseSize" => "1500", // Mock count
            "statusCode" => "S1000",
            "statusDetail" => "Success."
        ];
    }

    public function handleSubscriberList(array $data)
    {
        $version = $data['version'] ?? '1.0';

        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['requestPage'])) {
            return [
                "version" => $version,
                "statusCode" => "E1107",
                "statusDetail" => "Request Is Invalid. Refer The API Documentation For The Mandatory Fields And Correct Format Of The Request."
            ];
        }

        $requestPage = $data['requestPage'];
        if (!is_numeric($requestPage) || (int)$requestPage < 1) {
            return [
                "version" => $version,
                "statusCode" => "E1106",
                "statusDetail" => "Invalid Request Page, Page Number Should Be 1 Or Greater"
            ];
        }

        $requestPage = (int)$requestPage;
        $totalPages = intval(getenv('MOCK_SUBSCRIBER_TOTAL_PAGES') ?: 3);
        $pageSize = intval(getenv('MOCK_SUBSCRIBER_PAGE_SIZE') ?: 5);

        if ($requestPage > $totalPages) {
            return [
                "version" => $version,
                "statusCode" => "S1001",
                "statusDetail" => "No Subscribers Found",
                "nextPageNumber" => -1,
                "moreDataAvailable" => false,
                "subscribers" => []
            ];
        }

        $moreDataAvailable = ($requestPage < $totalPages);
        $nextPageNumber = $moreDataAvailable ? ($requestPage + 1) : -1;

        $statuses = ["REGISTERED", "TRIAL", "TEMPORARY_BLOCKED"];
        $amounts = ["30.00 LKR", "5.00 LKR", "10.00 LKR", "20.00 LKR", "50.00 LKR"];

        $subscribers = [];
        $startOffset = ($requestPage - 1) * $pageSize;

        for ($i = 0; $i < $pageSize; $i++) {
            $index = $startOffset + $i + 1;
            $phoneSuffix = str_pad((string)$index, 6, "0", STR_PAD_LEFT);
            $subscriberMsisdn = "tel:9471" . $phoneSuffix;

            // Deterministic date and status
            $day = str_pad((string)(($index % 28) + 1), 2, "0", STR_PAD_LEFT);
            $hour = str_pad((string)(($index * 3) % 24), 2, "0", STR_PAD_LEFT);
            $minute = str_pad((string)(($index * 7) % 60), 2, "0", STR_PAD_LEFT);
            $second = str_pad((string)(($index * 11) % 60), 2, "0", STR_PAD_LEFT);
            $lastChargedDate = "2026-01-{$day} {$hour}:{$minute}:{$second}";

            $status = $statuses[$i % count($statuses)];
            $amount = $amounts[$i % count($amounts)];

            $subscribers[] = [
                "subscriberId" => $subscriberMsisdn,
                "subscriptionStatus" => $status,
                "lastChargedDate" => $lastChargedDate,
                "lastChargedAmount" => $amount
            ];
        }

        return [
            "version" => $version,
            "statusCode" => "S1000",
            "statusDetail" => "Request was successfully processed",
            "nextPageNumber" => $nextPageNumber,
            "moreDataAvailable" => $moreDataAvailable,
            "subscribers" => $subscribers
        ];
    }

    private function generateRandomString(int $length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}
