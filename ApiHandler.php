<?php

class ApiHandler
{

    public function handleSmsSend($data)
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

    public function handleOtpRequest($data)
    {
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['subscriberId'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        return [
            "version" => "1.0",
            "statusCode" => "S1000",
            "referenceNo" => $this->generateId(15),
            "statusDetail" => "Success"
        ];
    }

    public function handleOtpVerify($data)
    {
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['referenceNo']) || !isset($data['otp'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        // Logic to simulate verification
        // For testing, let's say '123456' is always valid, or just always return success for the mock
        $isValid = $data['otp'] === '123456';

        if ($isValid) {
            return [
                "version" => "1.0",
                "statusCode" => "S1000",
                "subscriptionStatus" => "REGISTERED",
                "statusDetail" => "Success",
                "subscriberId" => "tel:" . $this->generateRandomString(10), // Example MSISDN
            ];
        } else {
            return $this->errorResponse("E1002", "Invalid OTP");
        }
    }

    private function errorResponse($code, $detail)
    {
        return [
            "version" => "1.0",
            "statusCode" => $code,
            "statusDetail" => $detail
        ];
    }

    private function generateId($length = 18)
    {
        $id = "";
        for ($i = 0; $i < $length; $i++) {
            $id .= mt_rand(0, 9);
        }
        return $id;
    }
    public function handleUserSubscription($data)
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

    public function handleSubscriberStatus($data)
    {
        if (!isset($data['applicationId']) || !isset($data['password']) || !isset($data['subscriberId'])) {
            return $this->errorResponse("E1001", "Missing mandatory parameters");
        }

        // Mock response: let's assume everyone is registered for simplicity, or random
        return [
            "version" => "1.0",
            "statusCode" => "S1000",
            "statusDetail" => "Request was successfully processed",
            "subscriptionStatus" => "REGISTERED"
        ];
    }

    public function handleBaseSize($data)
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
    private function generateRandomString($length = 10)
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
