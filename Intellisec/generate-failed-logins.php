<?php
/**
 * Generate Failed Login Attempts for Tirreno Dashboard
 * This populates the "Account login fail" section
 */

$apiKey = '1b174f77def9227babf1fe42287f6e01';
$sensorUrl = 'http://127.0.0.1:8000/sensor/';

// Suspicious users with multiple failed login attempts
$failedLoginUsers = [
    [
        'email' => 'darkphoenix@tempmail.xyz',
        'userName' => 'Dark Phoenix',
        'ip' => '185.220.101.5', // Tor exit node
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        'attempts' => 15, // Many failed attempts (bot/brute force)
    ],
    [
        'email' => 'testuser@throwaway.com',
        'userName' => 'Test User',
        'ip' => '202.96.0.0', // China
        'userAgent' => 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36',
        'attempts' => 8,
    ],
    [
        'email' => 'lucas.silva@correio.br',
        'userName' => 'Lucas Silva',
        'ip' => '177.67.82.103', // Brazil
        'userAgent' => 'Mozilla/5.0 (Android 10; Mobile) AppleWebKit/537.36',
        'attempts' => 5,
    ],
    [
        'email' => 'fake@tempmail.xyz',
        'userName' => 'Fake Account',
        'ip' => '185.220.103.7', // Tor exit node
        'userAgent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36',
        'attempts' => 12,
    ],
    [
        'email' => 'john.office@company.com',
        'userName' => 'John Office',
        'ip' => '72.21.91.29', // USA office IP
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        'attempts' => 3, // Forgot password
    ],
    [
        'email' => 'maria.garcia@email.es',
        'userName' => 'Maria Garcia',
        'ip' => '88.27.225.18', // Spain
        'userAgent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/537.36',
        'attempts' => 2,
    ],
];

$totalEvents = 0;
$successCount = 0;

echo "\n╔═══════════════════════════════════════════════════════════════╗\n";
echo "║         FAILED LOGIN ATTEMPTS GENERATOR                      ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

foreach ($failedLoginUsers as $user) {
    $userName = $user['userName'];
    $attempts = $user['attempts'];
    
    echo "🚫 {$userName} - {$attempts} failed login attempts\n";
    
    // Generate failed login events spread over time
    for ($i = 0; $i < $attempts; $i++) {
        // Spread attempts over the last few hours
        $minutesAgo = rand(10, 360); // 10 minutes to 6 hours ago
        $eventTime = date('Y-m-d H:i:s', strtotime("-{$minutesAgo} minutes"));
        
        $data = [
            'userName' => $user['userName'],
            'emailAddress' => $user['email'],
            'ipAddress' => $user['ip'],
            'url' => 'https://example.com/login',
            'userAgent' => $user['userAgent'],
            'eventTime' => $eventTime,
            'eventType' => 'account_login_fail', // Login Fail event type
        ];
        
        $ch = curl_init($sensorUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Api-Key: ' . $apiKey,
            'Content-Type: application/x-www-form-urlencoded',
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $totalEvents++;
        
        if ($httpCode == 204 || $httpCode == 200) {
            $successCount++;
            echo ".";
        } else {
            echo "✗";
        }
        
        // Small delay to avoid overwhelming the server
        usleep(50000); // 50ms
    }
    
    echo " ✓\n";
}

echo "\n╔═══════════════════════════════════════════════════════════════╗\n";
echo "║                  GENERATION COMPLETE!                         ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

echo "📊 Statistics:\n";
echo "   Total Failed Login Events: {$totalEvents}\n";
echo "   ✓ Successful: {$successCount}\n";
echo "   ✗ Failed: " . ($totalEvents - $successCount) . "\n\n";

echo "👥 Users with Failed Logins: " . count($failedLoginUsers) . "\n\n";

echo "🔍 Check the dashboard at: http://127.0.0.1:8000/\n";
echo "   The 'Account login fail' section should now be populated!\n\n";
