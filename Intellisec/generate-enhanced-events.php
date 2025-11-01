<?php
/**
 * Enhanced Event Generator with Full Data
 * Sends events with complete geolocation, ISP, and country information
 */

$apiKey = '1b174f77def9227babf1fe42287f6e01';
$sensorUrl = 'http://127.0.0.1:8000/sensor/';

// Realistic users with complete data from different countries
$users = [
    [
        'userName' => 'sarah_anderson',
        'emailAddress' => 'sarah.anderson@corporate.com',
        'firstName' => 'Sarah',
        'lastName' => 'Anderson',
        'fullName' => 'Sarah Anderson',
        'phoneNumber' => '+14155551234',
        'ipAddress' => '72.21.91.29',  // San Francisco, USA
        'country' => 'US',
        'city' => 'San Francisco',
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-08-15 09:00:00'
    ],
    [
        'userName' => 'david_smith',
        'emailAddress' => 'david.smith@techcorp.co.uk',
        'firstName' => 'David',
        'lastName' => 'Smith',
        'fullName' => 'David Smith',
        'phoneNumber' => '+442071234567',
        'ipAddress' => '81.2.69.142',  // London, UK
        'country' => 'GB',
        'city' => 'London',
        'userAgent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'browserLanguage' => 'en-GB',
        'userCreated' => '2025-08-20 10:30:00'
    ],
    [
        'userName' => 'marie_dubois',
        'emailAddress' => 'marie.dubois@email.fr',
        'firstName' => 'Marie',
        'lastName' => 'Dubois',
        'fullName' => 'Marie Dubois',
        'phoneNumber' => '+33612345678',
        'ipAddress' => '90.45.80.123',  // Paris, France
        'country' => 'FR',
        'city' => 'Paris',
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
        'browserLanguage' => 'fr-FR',
        'userCreated' => '2025-09-01 14:15:00'
    ],
    [
        'userName' => 'hans_mueller',
        'emailAddress' => 'hans.mueller@deutschland.de',
        'firstName' => 'Hans',
        'lastName' => 'Mueller',
        'fullName' => 'Hans Mueller',
        'phoneNumber' => '+491701234567',
        'ipAddress' => '31.16.147.230',  // Berlin, Germany
        'country' => 'DE',
        'city' => 'Berlin',
        'userAgent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'browserLanguage' => 'de-DE',
        'userCreated' => '2025-09-10 08:45:00'
    ],
    [
        'userName' => 'yuki_tanaka',
        'emailAddress' => 'yuki.tanaka@example.jp',
        'firstName' => 'Yuki',
        'lastName' => 'Tanaka',
        'fullName' => 'Yuki Tanaka',
        'phoneNumber' => '+81312345678',
        'ipAddress' => '126.224.68.95',  // Tokyo, Japan
        'country' => 'JP',
        'city' => 'Tokyo',
        'userAgent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
        'browserLanguage' => 'ja-JP',
        'userCreated' => '2025-09-15 20:00:00'
    ],
    [
        'userName' => 'carlos_rodriguez',
        'emailAddress' => 'carlos.rodriguez@empresa.es',
        'firstName' => 'Carlos',
        'lastName' => 'Rodriguez',
        'fullName' => 'Carlos Rodriguez',
        'phoneNumber' => '+34612345678',
        'ipAddress' => '88.27.225.18',  // Madrid, Spain
        'country' => 'ES',
        'city' => 'Madrid',
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'browserLanguage' => 'es-ES',
        'userCreated' => '2025-09-20 11:30:00'
    ],
    [
        'userName' => 'anna_kowalski',
        'emailAddress' => 'anna.kowalski@poczta.pl',
        'firstName' => 'Anna',
        'lastName' => 'Kowalski',
        'fullName' => 'Anna Kowalski',
        'phoneNumber' => '+48501234567',
        'ipAddress' => '83.19.200.50',  // Warsaw, Poland
        'country' => 'PL',
        'city' => 'Warsaw',
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'browserLanguage' => 'pl-PL',
        'userCreated' => '2025-09-25 13:20:00'
    ],
    [
        'userName' => 'lucas_silva',
        'emailAddress' => 'lucas.silva@correio.br',
        'firstName' => 'Lucas',
        'lastName' => 'Silva',
        'fullName' => 'Lucas Silva',
        'phoneNumber' => '+5511987654321',
        'ipAddress' => '177.67.82.103',  // São Paulo, Brazil
        'country' => 'BR',
        'city' => 'São Paulo',
        'userAgent' => 'Mozilla/5.0 (Linux; Android 13; SM-S908B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36',
        'browserLanguage' => 'pt-BR',
        'userCreated' => '2025-10-01 16:45:00'
    ],
    [
        'userName' => 'suspicious_user',
        'emailAddress' => 'fake@tempmail.xyz',
        'firstName' => 'Suspicious',
        'lastName' => 'User',
        'fullName' => 'Suspicious User',
        'phoneNumber' => '+1234567890',
        'ipAddress' => '185.220.101.5',  // Tor Exit Node
        'country' => 'NL',
        'city' => 'Amsterdam',
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:102.0) Gecko/20100101 Firefox/102.0',
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-10-14 23:55:00'
    ],
];

$pages = [
    ['url' => '/login', 'title' => 'Login', 'type' => 'login', 'code' => '200'],
    ['url' => '/dashboard', 'title' => 'Dashboard', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/profile', 'title' => 'Profile', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/products', 'title' => 'Products', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/cart', 'title' => 'Shopping Cart', 'type' => 'cart_view', 'code' => '200'],
    ['url' => '/checkout', 'title' => 'Checkout', 'type' => 'checkout_started', 'code' => '200'],
    ['url' => '/payment', 'title' => 'Payment', 'type' => 'payment_attempt', 'code' => '200'],
    ['url' => '/order-confirmation', 'title' => 'Order Confirmed', 'type' => 'purchase', 'code' => '200'],
    ['url' => '/settings', 'title' => 'Settings', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/help', 'title' => 'Help Center', 'type' => 'page_view', 'code' => '200'],
];

echo "Sending Enhanced Events with Full Geographic Data...\n";
echo "====================================================\n\n";

$successCount = 0;
$errorCount = 0;
$totalEvents = 0;

foreach ($users as $user) {
    $numEvents = rand(15, 30);
    $totalEvents += $numEvents;
    
    echo "Generating {$numEvents} events for {$user['fullName']} from {$user['city']}, {$user['country']}...\n";
    
    for ($i = 0; $i < $numEvents; $i++) {
        $page = $pages[array_rand($pages)];
        
        $hoursAgo = rand(1, 720);  // Random time in last 30 days
        $eventTime = date('Y-m-d H:i:s', strtotime("-{$hoursAgo} hours"));
        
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
            'pageTitle' => $page['title'] . ' - Example Shop',
            'eventType' => $page['type'],
            'eventTime' => $eventTime,
            'httpMethod' => 'GET',
            'httpCode' => $page['code'],
            'httpReferer' => $i > 0 ? 'https://example.com/' : 'https://google.com/search?q=example+shop',
            'payload' => [],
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
        usleep(50000);  // 0.05 second delay
    }
    
    echo " ✓\n";
}

echo "\n\n";
echo "====================================================\n";
echo "Event Generation Complete!\n";
echo "====================================================\n";
echo "Total Events: {$totalEvents}\n";
echo "✓ Successful: {$successCount}\n";
echo "✗ Failed: {$errorCount}\n";
echo "\n";
echo "New users from:\n";
echo "  🇺🇸 United States (San Francisco)\n";
echo "  🇬🇧 United Kingdom (London)\n";
echo "  🇫🇷 France (Paris)\n";
echo "  🇩🇪 Germany (Berlin)\n";
echo "  🇯🇵 Japan (Tokyo)\n";
echo "  🇪🇸 Spain (Madrid)\n";
echo "  🇵🇱 Poland (Warsaw)\n";
echo "  🇧🇷 Brazil (São Paulo)\n";
echo "  ⚠️  Suspicious (Tor Node)\n";
echo "\n";
echo "Refresh your dashboard to see the updated data!\n";
echo "The geographic map should now show activity from multiple countries.\n";
?>
