<?php

class Logger
{
    private $logFile;

    public function __construct($file = 'api.log')
    {
        $this->logFile = (strpos($file, '/') === 0) ? $file : __DIR__ . '/' . $file;
        date_default_timezone_set("Asia/Colombo");
    }

    public function log($method, $uri, $requestData, $responseData, $responseTimeMs = null)
    {
        $entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'method' => $method,
            'uri' => $uri,
            'request' => $requestData,
            'response' => $responseData,
            'responseTimeMs' => $responseTimeMs
        ];

        // Format as one JSON line per entry for easy parsing, or pretty print for readability
        // Let's go with formatted JSON block for readability as requested by user often looking at logs
        $logMessage = "--------------------------------------------------\n";
        $logMessage .= "Time: " . $entry['timestamp'] . "\n";
        $logMessage .= "Endpoint: " . $entry['method'] . " " . $entry['uri'] . "\n";
        if ($responseTimeMs !== null) {
            $logMessage .= "Response Time: {$responseTimeMs} ms\n";
        }
        $logMessage .= "Request: \n" . json_encode($entry['request'], JSON_PRETTY_PRINT) . "\n";
        $logMessage .= "Response: \n" . json_encode($entry['response'], JSON_PRETTY_PRINT) . "\n";
        $logMessage .= "--------------------------------------------------\n\n";

        file_put_contents($this->logFile, $logMessage, FILE_APPEND);
    }
}
