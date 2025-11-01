<?php
/**
 * Test script to send sample events to Tirreno
 * This simulates user activity on your website
 */

// Your Tracking ID (API Key)
$apiKey = '1b174f77def9227babf1fe42287f6e01';

// Sample test data - simulating a user visiting your website
$data = array(
    /////////// Required fields ///////////
    
    // Unique username
    'userName'        => 'testuser123',
    
    // User email
    'emailAddress'    => 'testuser@example.com',
    
    // User IP address (simulating a visitor from USA)
    'ipAddress'       => '8.8.8.8',
    
    // URL path of visited page
    'url'             => '/homepage',
    
    // User-agent
    'userAgent'       => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
    
    // Event timestamp
    'eventTime'       => date('Y-m-d H:i:s.v'),
    
    /////////// Optional fields ///////////
    
    'firstName'       => 'John',
    'lastName'        => 'Doe',
    'fullName'        => 'John Doe',
    'pageTitle'       => 'Homepage - My Website',
    'phoneNumber'     => '+1234567890',
    'httpReferer'     => 'https://google.com',
    'httpCode'        => '200',
    'browserLanguage' => 'en-US',
    'eventType'       => 'page_view',
    'httpMethod'      => 'GET',
    'userCreated'     => date('Y-m-d H:i:s', strtotime('-30 days')),
    'payload'         => [],
);

// Convert the event data to a query string
$dataString = http_build_query($data);

// Set up headers
$headers = [
    'Api-Key: ' . $apiKey,
    'Content-Type: application/x-www-form-urlencoded',
];

// Create a curl request to send the event data to the sensor
$ch = curl_init();
curl_setopt_array($ch, array(
    CURLOPT_URL            => 'http://127.0.0.1:8000/sensor/',
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $dataString,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_TIMEOUT_MS     => 5000,
    CURLOPT_HTTPHEADER     => $headers
));

// Send the request
echo "Sending test event to Tirreno...\n";
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo "Error: " . curl_error($ch) . "\n";
} else {
    echo "HTTP Response Code: " . $httpCode . "\n";
    echo "Response: " . $response . "\n";
    
    if ($httpCode == 200 || $httpCode == 201) {
        echo "\n✓ SUCCESS! Event sent successfully.\n";
        echo "Wait about 1 minute, then check your dashboard at http://127.0.0.1:8000/\n";
    } else {
        echo "\n✗ FAILED! Event was not accepted.\n";
    }
}

curl_close($ch);
?>
