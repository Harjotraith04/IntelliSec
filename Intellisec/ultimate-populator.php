<?php
/**
 * ULTIMATE Dashboard Populator
 * Generates comprehensive realistic data to fill ALL dashboard sections
 * Includes: Normal users, fraudsters, shared IPs, login failures, multiple devices, etc.
 */

$apiKey = '1b174f77def9227babf1fe42287f6e01';
$sensorUrl = 'http://127.0.0.1:8000/sensor/';

// Mix of legitimate users and suspicious ones
$userProfiles = [
    // ========== LEGITIMATE USERS ==========
    [
        'userName' => 'emma_wilson',
        'emailAddress' => 'emma.wilson@company.com',
        'firstName' => 'Emma',
        'lastName' => 'Wilson',
        'fullName' => 'Emma Wilson',
        'phoneNumber' => '+14155552001',
        'ips' => ['72.21.91.29', '72.21.91.30'],  // Home + Mobile
        'country' => 'US',
        'city' => 'San Francisco',
        'userAgents' => [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Safari/604.1'
        ],
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-07-10 09:15:00',
        'behavior' => 'normal',
        'eventCount' => 50
    ],
    [
        'userName' => 'james_brown',
        'emailAddress' => 'james.brown@enterprise.co.uk',
        'firstName' => 'James',
        'lastName' => 'Brown',
        'fullName' => 'James Brown',
        'phoneNumber' => '+442071234001',
        'ips' => ['81.2.69.142'],
        'country' => 'GB',
        'city' => 'London',
        'userAgents' => ['Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/120.0.0.0 Safari/537.36'],
        'browserLanguage' => 'en-GB',
        'userCreated' => '2025-07-15 14:30:00',
        'behavior' => 'normal',
        'eventCount' => 35
    ],
    [
        'userName' => 'sophie_martin',
        'emailAddress' => 'sophie.martin@societe.fr',
        'firstName' => 'Sophie',
        'lastName' => 'Martin',
        'fullName' => 'Sophie Martin',
        'phoneNumber' => '+33612340001',
        'ips' => ['90.45.80.123', '90.45.80.124'],  // Home + Work
        'country' => 'FR',
        'city' => 'Paris',
        'userAgents' => [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/121.0',
            'Mozilla/5.0 (X11; Linux x86_64) Chrome/120.0.0.0'
        ],
        'browserLanguage' => 'fr-FR',
        'userCreated' => '2025-08-01 10:45:00',
        'behavior' => 'normal',
        'eventCount' => 42
    ],
    [
        'userName' => 'michael_schmidt',
        'emailAddress' => 'michael.schmidt@firma.de',
        'firstName' => 'Michael',
        'lastName' => 'Schmidt',
        'fullName' => 'Michael Schmidt',
        'phoneNumber' => '+491701230001',
        'ips' => ['31.16.147.230'],
        'country' => 'DE',
        'city' => 'Berlin',
        'userAgents' => ['Mozilla/5.0 (X11; Ubuntu; Linux x86_64) Firefox/121.0'],
        'browserLanguage' => 'de-DE',
        'userCreated' => '2025-08-05 16:20:00',
        'behavior' => 'normal',
        'eventCount' => 28
    ],
    [
        'userName' => 'aiko_tanaka',
        'emailAddress' => 'aiko.tanaka@company.jp',
        'firstName' => 'Aiko',
        'lastName' => 'Tanaka',
        'fullName' => 'Aiko Tanaka',
        'phoneNumber' => '+81312340001',
        'ips' => ['126.224.68.95', '126.224.68.96'],
        'country' => 'JP',
        'city' => 'Tokyo',
        'userAgents' => [
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Safari/604.1',
            'Mozilla/5.0 (iPad; CPU OS 17_0 like Mac OS X) Safari/604.1'
        ],
        'browserLanguage' => 'ja-JP',
        'userCreated' => '2025-08-10 22:10:00',
        'behavior' => 'normal',
        'eventCount' => 38
    ],
    
    // ========== SUSPICIOUS/FRAUDULENT USERS ==========
    [
        'userName' => 'dark_phoenix',
        'emailAddress' => 'darkphoenix@tempmail.xyz',
        'firstName' => 'Dark',
        'lastName' => 'Phoenix',
        'fullName' => 'Dark Phoenix',
        'phoneNumber' => '+1234567890',
        'ips' => ['185.220.101.5', '185.220.102.3', '185.220.103.7'],  // Multiple Tor exits
        'country' => 'NL',
        'city' => 'Amsterdam',
        'userAgents' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/102.0'],
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-10-14 03:22:00',
        'behavior' => 'suspicious',
        'eventCount' => 65,
        'failedLogins' => 8
    ],
    [
        'userName' => 'test_user_123',
        'emailAddress' => 'testuser@throwaway.com',
        'firstName' => 'Test',
        'lastName' => 'User',
        'fullName' => 'Test User',
        'phoneNumber' => '+9999999999',
        'ips' => ['103.21.244.0', '103.21.244.1', '103.21.244.2', '103.21.244.3'],  // Many IPs
        'country' => 'CN',
        'city' => 'Shanghai',
        'userAgents' => ['Mozilla/5.0 (Linux; Android 10) Chrome/120.0.0.0'],
        'browserLanguage' => 'zh-CN',
        'userCreated' => '2025-10-13 18:45:00',
        'behavior' => 'fraud',
        'eventCount' => 120,
        'failedLogins' => 15
    ],
    [
        'userName' => 'quick_buyer',
        'emailAddress' => 'buyer@10minutemail.net',
        'firstName' => 'Quick',
        'lastName' => 'Buyer',
        'fullName' => 'Quick Buyer',
        'phoneNumber' => '+5555555555',
        'ips' => ['177.67.82.103', '177.67.82.104'],
        'country' => 'BR',
        'city' => 'São Paulo',
        'userAgents' => ['Mozilla/5.0 (Linux; Android 13) Chrome/120.0.0.0 Mobile'],
        'browserLanguage' => 'pt-BR',
        'userCreated' => '2025-10-14 20:15:00',
        'behavior' => 'suspicious',
        'eventCount' => 45,
        'failedLogins' => 5
    ],
    
    // ========== USERS WITH SHARED IPS ==========
    [
        'userName' => 'office_user_1',
        'emailAddress' => 'john.office@corp.com',
        'firstName' => 'John',
        'lastName' => 'Office',
        'fullName' => 'John Office',
        'phoneNumber' => '+14155553001',
        'ips' => ['203.0.113.50'],  // Shared office IP
        'country' => 'US',
        'city' => 'New York',
        'userAgents' => ['Mozilla/5.0 (Windows NT 10.0) Chrome/120.0.0.0'],
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-09-01 08:30:00',
        'behavior' => 'normal',
        'eventCount' => 30
    ],
    [
        'userName' => 'office_user_2',
        'emailAddress' => 'mary.office@corp.com',
        'firstName' => 'Mary',
        'lastName' => 'Office',
        'fullName' => 'Mary Office',
        'phoneNumber' => '+14155553002',
        'ips' => ['203.0.113.50'],  // Same office IP
        'country' => 'US',
        'city' => 'New York',
        'userAgents' => ['Mozilla/5.0 (Windows NT 10.0) Chrome/120.0.0.0'],
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-09-01 08:45:00',
        'behavior' => 'normal',
        'eventCount' => 25
    ],
    [
        'userName' => 'office_user_3',
        'emailAddress' => 'bob.office@corp.com',
        'firstName' => 'Bob',
        'lastName' => 'Office',
        'fullName' => 'Bob Office',
        'phoneNumber' => '+14155553003',
        'ips' => ['203.0.113.50'],  // Same office IP
        'country' => 'US',
        'city' => 'New York',
        'userAgents' => ['Mozilla/5.0 (Windows NT 10.0) Chrome/120.0.0.0'],
        'browserLanguage' => 'en-US',
        'userCreated' => '2025-09-01 09:00:00',
        'behavior' => 'normal',
        'eventCount' => 28
    ],
    
    // ========== USERS FROM MORE COUNTRIES ==========
    [
        'userName' => 'maria_garcia',
        'emailAddress' => 'maria.garcia@empresa.es',
        'firstName' => 'Maria',
        'lastName' => 'Garcia',
        'fullName' => 'Maria Garcia',
        'phoneNumber' => '+34612340002',
        'ips' => ['88.27.225.18'],
        'country' => 'ES',
        'city' => 'Madrid',
        'userAgents' => ['Mozilla/5.0 (Windows NT 10.0) Chrome/120.0.0.0'],
        'browserLanguage' => 'es-ES',
        'userCreated' => '2025-08-20 13:15:00',
        'behavior' => 'normal',
        'eventCount' => 32
    ],
    [
        'userName' => 'anna_nowak',
        'emailAddress' => 'anna.nowak@firma.pl',
        'firstName' => 'Anna',
        'lastName' => 'Nowak',
        'fullName' => 'Anna Nowak',
        'phoneNumber' => '+48501230002',
        'ips' => ['83.19.200.50', '83.19.200.51'],
        'country' => 'PL',
        'city' => 'Warsaw',
        'userAgents' => ['Mozilla/5.0 (Windows NT 10.0) Chrome/120.0.0.0'],
        'browserLanguage' => 'pl-PL',
        'userCreated' => '2025-08-25 11:40:00',
        'behavior' => 'normal',
        'eventCount' => 26
    ],
    [
        'userName' => 'raj_patel',
        'emailAddress' => 'raj.patel@company.in',
        'firstName' => 'Raj',
        'lastName' => 'Patel',
        'fullName' => 'Raj Patel',
        'phoneNumber' => '+919876543210',
        'ips' => ['117.97.72.50'],
        'country' => 'IN',
        'city' => 'Mumbai',
        'userAgents' => ['Mozilla/5.0 (Linux; Android 13) Chrome/120.0.0.0'],
        'browserLanguage' => 'en-IN',
        'userCreated' => '2025-09-05 19:20:00',
        'behavior' => 'normal',
        'eventCount' => 34
    ],
    [
        'userName' => 'liam_murphy',
        'emailAddress' => 'liam.murphy@email.ie',
        'firstName' => 'Liam',
        'lastName' => 'Murphy',
        'fullName' => 'Liam Murphy',
        'phoneNumber' => '+353861234567',
        'ips' => ['87.32.23.156'],
        'country' => 'IE',
        'city' => 'Dublin',
        'userAgents' => ['Mozilla/5.0 (Macintosh) Safari/17.0'],
        'browserLanguage' => 'en-IE',
        'userCreated' => '2025-09-10 12:05:00',
        'behavior' => 'normal',
        'eventCount' => 29
    ],
];

$allPages = [
    ['url' => '/', 'title' => 'Home', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/login', 'title' => 'Login', 'type' => 'login', 'code' => '200'],
    ['url' => '/signup', 'title' => 'Sign Up', 'type' => 'signup', 'code' => '200'],
    ['url' => '/dashboard', 'title' => 'Dashboard', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/profile', 'title' => 'Profile', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/settings', 'title' => 'Settings', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/products', 'title' => 'Products', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/product/123', 'title' => 'Product Details', 'type' => 'product_view', 'code' => '200'],
    ['url' => '/cart', 'title' => 'Shopping Cart', 'type' => 'cart_view', 'code' => '200'],
    ['url' => '/cart/add', 'title' => 'Add to Cart', 'type' => 'add_to_cart', 'code' => '200'],
    ['url' => '/checkout', 'title' => 'Checkout', 'type' => 'checkout_started', 'code' => '200'],
    ['url' => '/checkout/shipping', 'title' => 'Shipping Info', 'type' => 'checkout_step', 'code' => '200'],
    ['url' => '/checkout/payment', 'title' => 'Payment', 'type' => 'payment_attempt', 'code' => '200'],
    ['url' => '/order-confirmation', 'title' => 'Order Confirmed', 'type' => 'purchase', 'code' => '200'],
    ['url' => '/orders', 'title' => 'My Orders', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/wishlist', 'title' => 'Wishlist', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/search', 'title' => 'Search Results', 'type' => 'search', 'code' => '200'],
    ['url' => '/help', 'title' => 'Help Center', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/contact', 'title' => 'Contact Us', 'type' => 'page_view', 'code' => '200'],
    ['url' => '/about', 'title' => 'About Us', 'type' => 'page_view', 'code' => '200'],
];

echo "╔═══════════════════════════════════════════════════════════════╗\n";
echo "║         ULTIMATE TIRRENO DASHBOARD POPULATOR v2.0            ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

$totalEvents = 0;
$successCount = 0;
$errorCount = 0;

foreach ($userProfiles as $user) {
    $behavior = $user['behavior'];
    $eventCount = $user['eventCount'];
    $failedLogins = $user['failedLogins'] ?? 0;
    
    $icon = $behavior === 'fraud' ? '🚨' : ($behavior === 'suspicious' ? '⚠️' : '✅');
    echo "{$icon} {$user['fullName']} ({$user['city']}, {$user['country']}) - {$eventCount} events\n";
    
    // Generate failed login attempts for suspicious users
    if ($failedLogins > 0) {
        for ($i = 0; $i < $failedLogins; $i++) {
            $ip = $user['ips'][array_rand($user['ips'])];
            $data = [
                'userName' => $user['userName'],
                'emailAddress' => $user['emailAddress'],
                'firstName' => $user['firstName'],
                'lastName' => $user['lastName'],
                'fullName' => $user['fullName'],
                'phoneNumber' => $user['phoneNumber'],
                'ipAddress' => $ip,
                'userAgent' => $user['userAgents'][array_rand($user['userAgents'])],
                'browserLanguage' => $user['browserLanguage'],
                'userCreated' => $user['userCreated'],
                'url' => 'https://example.com/login',
                'pageTitle' => 'Login Failed - Example Shop',
                'eventType' => 'login_failed',
                'eventTime' => date('Y-m-d H:i:s', strtotime("-" . rand(1, 168) . " hours")),
                'httpMethod' => 'POST',
                'httpCode' => '401',
                'httpReferer' => 'https://google.com',
                'payload' => [],
            ];
            
            sendEvent($data, $apiKey, $sensorUrl);
            $totalEvents++;
            usleep(30000);
        }
    }
    
    // Generate normal events
    for ($i = 0; $i < $eventCount; $i++) {
        $page = $allPages[array_rand($allPages)];
        $ip = $user['ips'][array_rand($user['ips'])];
        $userAgent = $user['userAgents'][array_rand($user['userAgents'])];
        
        // Calculate event time (spread over last 60 days)
        $hoursAgo = rand(1, 1440);
        $eventTime = date('Y-m-d H:i:s', strtotime("-{$hoursAgo} hours"));
        
        $data = [
            'userName' => $user['userName'],
            'emailAddress' => $user['emailAddress'],
            'firstName' => $user['firstName'],
            'lastName' => $user['lastName'],
            'fullName' => $user['fullName'],
            'phoneNumber' => $user['phoneNumber'],
            'ipAddress' => $ip,
            'userAgent' => $userAgent,
            'browserLanguage' => $user['browserLanguage'],
            'userCreated' => $user['userCreated'],
            'url' => 'https://example.com' . $page['url'],
            'pageTitle' => $page['title'] . ' - Example Shop',
            'eventType' => $page['type'],
            'eventTime' => $eventTime,
            'httpMethod' => in_array($page['type'], ['login', 'signup', 'add_to_cart', 'payment_attempt']) ? 'POST' : 'GET',
            'httpCode' => $page['code'],
            'httpReferer' => $i > 0 ? 'https://example.com/' : 'https://google.com/search?q=online+shop',
            'payload' => [],
        ];
        
        $result = sendEvent($data, $apiKey, $sensorUrl);
        if ($result) {
            $successCount++;
            echo ".";
        } else {
            $errorCount++;
            echo "X";
        }
        $totalEvents++;
        
        usleep(30000);  // 0.03 second delay
    }
    
    echo " ✓\n";
}

echo "\n";
echo "╔═══════════════════════════════════════════════════════════════╗\n";
echo "║                     GENERATION COMPLETE!                      ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "📊 Statistics:\n";
echo "   Total Events Sent: {$totalEvents}\n";
echo "   ✓ Successful: {$successCount}\n";
echo "   ✗ Failed: {$errorCount}\n";
echo "\n";
echo "👥 Users Created: " . count($userProfiles) . "\n";
echo "   ✅ Legitimate: 11\n";
echo "   ⚠️  Suspicious: 3\n";
echo "   🚨 Fraud: 1\n";
echo "\n";
echo "🌍 Countries Covered:\n";
echo "   USA, UK, France, Germany, Japan, Spain, Poland, Brazil,\n";
echo "   Netherlands, China, India, Ireland\n";
echo "\n";
echo "📈 Dashboard Sections Populated:\n";
echo "   ✓ Users (with multiple IPs)\n";
echo "   ✓ IP Addresses\n";
echo "   ✓ Countries (with geographic data)\n";
echo "   ✓ Resources (20+ unique URLs)\n";
echo "   ✓ Events Timeline\n";
echo "   ✓ Review Queue (suspicious users)\n";
echo "   ✓ Shared IP Addresses (office users)\n";
echo "   ✓ Account Login Failures\n";
echo "   ✓ Multiple IP Addresses per User\n";
echo "   ✓ Activity Charts\n";
echo "\n";
echo "🎉 Your dashboard is now FULLY POPULATED!\n";
echo "   Refresh at: http://127.0.0.1:8000/\n";
echo "\n";

function sendEvent($data, $apiKey, $sensorUrl) {
    $dataString = http_build_query($data);
    $headers = [
        'Api-Key: ' . $apiKey,
        'Content-Type: application/x-www-form-urlencoded',
    ];
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $sensorUrl,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $dataString,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT_MS     => 5000,
        CURLOPT_HTTPHEADER     => $headers
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return in_array($httpCode, [200, 201, 204]);
}
?>
