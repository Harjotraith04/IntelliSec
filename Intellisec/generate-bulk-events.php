<?php
/**
 * Bulk Event Generator for Tirreno
 * This sends multiple realistic events to populate your dashboard
 */

// Your API Key from the dashboard  
$apiKey = '1b174f77def9227babf1fe42287f6e01';  // Use the correct API key from the dashboard
$sensorUrl = 'http://127.0.0.1:8000/sensor/';

// Sample users
$users = [
    [
        'userName' => 'johndoe',
        'emailAddress' => 'john.doe@example.com',
        'firstName' => 'John',
        'lastName' => 'Doe',
        'fullName' => 'John Doe',
        'phoneNumber' => '+1234567890',
        'ipAddress' => '8.8.8.8',
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-09-15 10:30:00'
    ],
    [
        'userName' => 'janesmith',
        'emailAddress' => 'jane.smith@testmail.com',
        'firstName' => 'Jane',
        'lastName' => 'Smith',
        'fullName' => 'Jane Smith',
        'phoneNumber' => '+1987654321',
        'ipAddress' => '1.1.1.1',
        'userAgent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15A372 Safari/604.1',
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-09-20 11:00:00'
    ],
    [
        'userName' => 'bobjohnson',
        'emailAddress' => 'bob.j@suspicious.com',
        'firstName' => 'Bob',
        'lastName' => 'Johnson',
        'fullName' => 'Bob Johnson',
        'phoneNumber' => '+4471234567',
        'ipAddress' => '185.220.101.1',  // Tor exit node
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
        'browserLanguage' => 'en-GB',
        'userCreated' => '2025-10-01 09:15:00'
    ],
    [
        'userName' => 'alicew',
        'emailAddress' => 'alice.w@gmail.com',
        'firstName' => 'Alice',
        'lastName' => 'Williams',
        'fullName' => 'Alice Williams',
        'phoneNumber' => '+33612345678',
        'ipAddress' => '195.154.122.33',
        'userAgent' => 'Mozilla/5.0 (iPad; CPU OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15A5341f Safari/604.1',
        'browserLanguage' => 'fr-FR',
        'userCreated' => '2025-10-05 14:45:00'
    ],
    [
        'userName' => 'charlieb',
        'emailAddress' => 'charlie@shady.net',
        'firstName' => 'Charlie',
        'lastName' => 'Brown',
        'fullName' => 'Charlie Brown',
        'phoneNumber' => '+8613800138000',
        'ipAddress' => '103.21.244.0',
        'userAgent' => 'Mozilla/5.0 (Linux; Android 10; SM-G973F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/88.0.4324.181 Mobile Safari/537.36',
        'browserLanguage' => 'zh-CN',
        'userCreated' => '2025-10-10 08:00:00'
    ],
];

// Sample URLs/pages
$pages = [
    ['url' => '/login', 'title' => 'Login - Example Site', 'type' => 'login'],
    ['url' => '/dashboard', 'title' => 'Dashboard - Example Site', 'type' => 'page_view'],
    ['url' => '/profile', 'title' => 'User Profile - Example Site', 'type' => 'page_view'],
    ['url' => '/checkout', 'title' => 'Checkout - Example Site', 'type' => 'checkout_started'],
    ['url' => '/payment', 'title' => 'Payment - Example Site', 'type' => 'payment_attempt'],
    ['url' => '/home', 'title' => 'Home - Example Site', 'type' => 'page_view'],
    ['url' => '/about', 'title' => 'About Us - Example Site', 'type' => 'page_view'],
];

echo "Starting to send events to Tirreno...\n\n";
$successCount = 0;
$errorCount = 0;

// Generate events for each user
foreach ($users as $userIndex => $user) {
    $numEvents = rand(5, 20);  // Each user will have 5-20 events
    
    echo "Generating $numEvents events for {$user['fullName']}...\n";
    
    for ($i = 0; $i < $numEvents; $i++) {
        $page = $pages[array_rand($pages)];
        
        // Create event data
        $data = array(
            'userName' => $user['userName'],
            'emailAddress' => $user['emailAddress'],
            'firstName' => $user['firstName'],
            'lastName' => $user['lastName'],
            'fullName' => $user['fullName'],
            'phoneNumber' => $user['phoneNumber'],
            'ipAddress' => $user['ipAddress'],
            'userAgent' => $user['userAgent'],
            'browserLanguage' => $user['browserLanguage'],
            'userCreated' => $user['userCreated'],
            
            'url' => 'https://example.com' . $page['url'],
            'pageTitle' => $page['title'],
            'eventType' => $page['type'],
            'eventTime' => date('Y-m-d H:i:s.v', strtotime("-" . rand(0, 720) . " hours")),  // Random time in last 30 days
            'httpMethod' => 'GET',
            'httpCode' => '200',
            'httpReferer' => 'https://google.com',
            'payload' => [],
        );
        
        // Send event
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
            CURLOPT_HTTPHEADER     => $headers
        ));
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if ($httpCode == 200 || $httpCode == 201 || $httpCode == 204) {
            $successCount++;
            echo ".";
        } else {
            $errorCount++;
            echo "X";
        }
        
        curl_close($ch);
        
        // Small delay to avoid overwhelming the server
        usleep(100000);  // 0.1 second
    }
    
    echo " Done!\n";
}

echo "\n\n";
echo "=====================================\n";
echo "Event Generation Complete!\n";
echo "=====================================\n";
echo "Total Events Sent: " . ($successCount + $errorCount) . "\n";
echo "✓ Successful: $successCount\n";
echo "✗ Failed: $errorCount\n";
echo "\nRefresh your dashboard at http://127.0.0.1:8000/ to see the data!\n";
echo "Wait about 1 minute for data to be processed.\n";
?>
