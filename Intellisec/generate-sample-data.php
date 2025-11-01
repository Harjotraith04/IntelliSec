<?php
/**
 * Populate Tirreno with sample data for testing
 * This script will create realistic sample events to populate all dashboard sections
 */

require __DIR__ . '/index.php';

echo "=== Tirreno Sample Data Generator ===\n\n";

// Get the API key
$apiKeyModel = new \Models\ApiKeys();
$apiKeys = $apiKeyModel->getAll();

if (empty($apiKeys)) {
    echo "ERROR: No API key found! Please create an API key first at http://127.0.0.1:8000/api\n";
    exit(1);
}

$apiKey = $apiKeys[0]['key'];
$apiKeyId = $apiKeys[0]['id'];

echo "Using API Key: $apiKey\n";
echo "Generating sample data...\n\n";

// Sample data sets
$usernames = ['alice123', 'bob_smith', 'charlie99', 'diana_jones', 'eve_admin', 'frank_user', 'grace_lee', 'henry_wang'];
$emails = ['alice@example.com', 'bob@company.com', 'charlie@test.org', 'diana@email.com', 'eve@domain.net', 'frank@site.io', 'grace@web.com', 'henry@mail.co'];
$firstNames = ['Alice', 'Bob', 'Charlie', 'Diana', 'Eve', 'Frank', 'Grace', 'Henry'];
$lastNames = ['Anderson', 'Smith', 'Johnson', 'Jones', 'Williams', 'Brown', 'Lee', 'Wang'];
$ipAddresses = ['8.8.8.8', '1.1.1.1', '208.67.222.222', '185.228.168.9', '198.41.128.143', '192.0.2.1', '203.0.113.5', '198.51.100.10'];
$countries = ['US', 'GB', 'DE', 'FR', 'JP', 'AU', 'CA', 'NL'];
$urls = ['/home', '/dashboard', '/products', '/checkout', '/profile', '/settings', '/search', '/about', '/contact', '/login'];
$userAgents = [
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
    'Mozilla/5.0 (iPad; CPU OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/121.0',
    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15'
];
$eventTypes = ['page_view', 'button_click', 'form_submit', 'purchase', 'signup', 'login', 'logout', 'search'];
$phoneNumbers = ['+1-555-0101', '+44-20-1234-5678', '+49-30-12345678', '+33-1-23-45-67-89', '+81-3-1234-5678', '+61-2-1234-5678', '+1-416-555-0199', '+31-20-123-4567'];

// Database connection
$db = $f3->get('DB');

echo "Creating sample events...\n";

$eventsCreated = 0;
$startDate = strtotime('-30 days');
$endDate = time();

// Generate 100 sample events
for ($i = 0; $i < 100; $i++) {
    $userIndex = $i % count($usernames);
    $ipIndex = $i % count($ipAddresses);
    
    // Random timestamp within last 30 days
    $timestamp = rand($startDate, $endDate);
    $eventTime = date('Y-m-d H:i:s', $timestamp);
    $userCreated = date('Y-m-d H:i:s', strtotime('-' . rand(30, 365) . ' days'));
    
    // Prepare event data
    $data = [
        'userName' => $usernames[$userIndex],
        'emailAddress' => $emails[$userIndex],
        'ipAddress' => $ipAddresses[$ipIndex],
        'url' => $urls[array_rand($urls)],
        'userAgent' => $userAgents[array_rand($userAgents)],
        'eventTime' => $eventTime,
        'firstName' => $firstNames[$userIndex],
        'lastName' => $lastNames[$userIndex],
        'fullName' => $firstNames[$userIndex] . ' ' . $lastNames[$userIndex],
        'pageTitle' => 'Page ' . rand(1, 10),
        'phoneNumber' => $phoneNumbers[$userIndex],
        'httpReferer' => (rand(0, 1) ? 'https://google.com' : 'https://facebook.com'),
        'httpCode' => '200',
        'browserLanguage' => 'en-US',
        'eventType' => $eventTypes[array_rand($eventTypes)],
        'httpMethod' => (rand(0, 1) ? 'GET' : 'POST'),
        'userCreated' => $userCreated
    ];
    
    // Build query string
    $dataString = http_build_query($data);
    
    // Set up headers
    $headers = [
        'Api-Key: ' . $apiKey,
        'Content-Type: application/x-www-form-urlencoded',
    ];
    
    // Send to sensor
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => 'http://127.0.0.1:8000/sensor/',
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $dataString,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT_MS => 5000,
        CURLOPT_HTTPHEADER => $headers
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200 || $httpCode == 201) {
        $eventsCreated++;
        echo ".";
        if ($eventsCreated % 10 == 0) {
            echo " ($eventsCreated)\n";
        }
    } else {
        echo "X";
    }
    
    // Small delay to avoid overwhelming the system
    usleep(100000); // 0.1 second
}

echo "\n\n=== Summary ===\n";
echo "Total events created: $eventsCreated\n";
echo "Users: " . count($usernames) . "\n";
echo "IP addresses: " . count($ipAddresses) . "\n";
echo "Date range: Last 30 days\n\n";

echo "✓ Sample data generation complete!\n";
echo "\nNow visit your dashboard at http://127.0.0.1:8000/ to see the data!\n";
echo "\nNote: It may take about 1 minute for all data to be processed and appear in reports.\n";
?>
