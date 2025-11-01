<?php
// Test a single event to see the error
$apiKey = 'abc123def456sample789key';
$sensorUrl = 'http://127.0.0.1:8000/sensor/';

$data = array(
    'userName' => 'testuser',
    'emailAddress' => 'test@example.com',
    'ipAddress' => '8.8.8.8',
    'url' => 'https://example.com/test',
    'userAgent' => 'Mozilla/5.0',
    'eventTime' => date('Y-m-d H:i:s.v'),
);

$dataString = http_build_query($data);
$headers = [
    'Api-Key: ' . $apiKey,
    'Content-Type: application/x-www-form-urlencoded',
];

$ch = curl_init();
curl_setopt_array($ch, array(
    CURLOPT_URL            => $sensorUrl,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $dataString,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_TIMEOUT_MS     => 5000,
    CURLOPT_HTTPHEADER     => $headers,
    CURLOPT_VERBOSE        => true,
));

echo "Sending test event...\n\n";
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "HTTP Response Code: $httpCode\n";
echo "Response Body:\n";
echo $response . "\n";

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch) . "\n";
}

curl_close($ch);
?>
