<?php

// Increase execution time limit to accommodate the 40-second simulated delay
set_time_limit(60);
$startTime = microtime(true);

require_once 'loadEnv.php';
require_once 'ApiHandler.php';

header('Content-Type: application/json');

// simple router
$requestUri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remove query string and base path if needed
// Assuming hosted at /telco-sample-api/ or similar, we look for key segments
$path = parse_url($requestUri, PHP_URL_PATH);

require_once 'Logger.php';

$handler = new ApiHandler();
$logger = new Logger();
$input = json_decode(file_get_contents('php://input'), true);

if ($method !== 'POST') {
    http_response_code(405);
    $errorResp = ["error" => "Only POST method allowed"];
    echo json_encode($errorResp);
    exit;
}

// Log incoming request for debugging (optional)
// file_put_contents('request_log.txt', print_r([$path, $input], true), FILE_APPEND);

// Simulate occasional 40-second delay
$simulateDelay = filter_var(getenv('SIMULATE_DELAY'), FILTER_VALIDATE_BOOLEAN);
if ($simulateDelay) {
    $simulateRandomDelay = filter_var(getenv('SIMULATE_RANDOM_DELAY'), FILTER_VALIDATE_BOOLEAN);

    // If random is requested, calculate the 10% chance. 
    // If random is NOT requested, trigger the delay 100% of the time.
    if (!$simulateRandomDelay || rand(1, 10) === 1) { 
        sleep(intval(getenv('DELAY_SECONDS') ?? 40)); // Delay for specified seconds
    }
}

$response = null;

if (strpos($path, '/ussd/send') !== false) {
    $response = $handler->handleUssd($input);
} elseif (strpos($path, '/sms/send') !== false) {
    $response = $handler->handleSmsSend($input);
} elseif (strpos($path, '/otp/request') !== false) {
    $response = $handler->handleOtpRequest($input);
} elseif (strpos($path, '/otp/verify') !== false) {
    $response = $handler->handleOtpVerify($input);
} elseif (strpos($path, '/subscription/send') !== false) {
    $response = $handler->handleUserSubscription($input);
} elseif (strpos($path, '/subscription/getStatus') !== false) {
    $response = $handler->handleSubscriberStatus($input);
} elseif (strpos($path, '/subscription/query-base') !== false) {
    $response = $handler->handleBaseSize($input);
} elseif (strpos($path, '/subscription/getSubscriberList') !== false) {
    $response = $handler->handleSubscriberList($input);
} else {
    http_response_code(404);
    $response = ["status" => "404", "message" => "Endpoint not found: $path"];
}

// Log and Response
$responseTimeMs = round((microtime(true) - $startTime) * 1000);
$logger->log($method, $path, $input, $response, $responseTimeMs);
echo json_encode($response);
