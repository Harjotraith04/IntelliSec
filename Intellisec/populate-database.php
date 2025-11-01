<?php
/**
 * Direct database population script for Tirreno
 * This bypasses the sensor API and inserts data directly
 */

echo "=== Tirreno Direct Database Population ===\n\n";

// Database connection
$dsn = "pgsql:host=127.0.0.1;port=5432;dbname=tirreno";
$username = "tirreno_user";
$password = "tirreno123";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connected to database\n\n";
} catch (PDOException $e) {
    die("ERROR: Could not connect to database: " . $e->getMessage() . "\n");
}

// Get API key
$stmt = $pdo->query("SELECT id, key FROM dshb_api ORDER BY id LIMIT 1");
$apiKey = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$apiKey) {
    echo "No API key found. Creating one...\n";
    // Create an API key
    $newKey = bin2hex(random_bytes(16));
    $stmt = $pdo->prepare("INSERT INTO dshb_api (key, created, updated) VALUES (?, NOW(), NOW()) RETURNING id");
    $stmt->execute([$newKey]);
    $apiKeyId = $stmt->fetchColumn();
    echo "✓ Created API key: $newKey (ID: $apiKeyId)\n";
} else {
    $apiKeyId = $apiKey['id'];
    echo "Using existing API Key ID: $apiKeyId\n";
}
echo "Generating sample data...\n\n";

// Sample data
$users = [
    ['alice123', 'alice@example.com', 'Alice', 'Anderson', '+1-555-0101'],
    ['bob_smith', 'bob@company.com', 'Bob', 'Smith', '+44-20-1234-5678'],
    ['charlie99', 'charlie@test.org', 'Charlie', 'Johnson', '+49-30-12345678'],
    ['diana_jones', 'diana@email.com', 'Diana', 'Jones', '+33-1-23-45-67-89'],
    ['eve_admin', 'eve@domain.net', 'Eve', 'Williams', '+81-3-1234-5678'],
    ['frank_user', 'frank@site.io', 'Frank', 'Brown', '+61-2-1234-5678'],
    ['grace_lee', 'grace@web.com', 'Grace', 'Lee', '+1-416-555-0199'],
    ['henry_wang', 'henry@mail.co', 'Henry', 'Wang', '+31-20-123-4567']
];

$ips = [
    ['8.8.8.8', 'US', 'Google'],
    ['1.1.1.1', 'US', 'Cloudflare'],
    ['208.67.222.222', 'US', 'Cisco'],
    ['185.228.168.9', 'NL', 'DigitalOcean'],
    ['198.41.128.143', 'GB', 'Amazon'],
    ['192.0.2.1', 'US', 'TEST-NET'],
    ['203.0.113.5', 'AU', 'TEST-NET'],
    ['198.51.100.10', 'CA', 'TEST-NET']
];

$domains = ['example.com', 'company.com', 'test.org', 'email.com', 'domain.net', 'site.io', 'web.com', 'mail.co'];
$urls = ['/home', '/dashboard', '/products', '/checkout', '/profile', '/settings', '/search', '/about', '/contact'];
$eventTypes = [1, 2, 3, 4, 5]; // page_view, click, form_submit, etc.

echo "Inserting countries...\n";
$countries = ['US' => 'United States', 'GB' => 'United Kingdom', 'NL' => 'Netherlands', 'AU' => 'Australia', 'CA' => 'Canada'];
foreach ($countries as $code => $name) {
    $pdo->exec("INSERT INTO country (key, title) VALUES ('$code', '$name') ON CONFLICT DO NOTHING");
}

echo "Inserting ISPs...\n";
$isps = ['Google', 'Cloudflare', 'Cisco', 'DigitalOcean', 'Amazon', 'TEST-NET'];
foreach ($isps as $isp) {
    $pdo->exec("INSERT INTO isp (title) VALUES ('$isp') ON CONFLICT DO NOTHING");
}

echo "Inserting domains...\n";
foreach ($domains as $domain) {
    $stmt = $pdo->prepare("INSERT INTO domain (title, api) VALUES (?, ?) ON CONFLICT DO NOTHING");
    $stmt->execute([$domain, $apiKeyId]);
}

echo "Inserting IP addresses...\n";
foreach ($ips as $ip) {
    $countryStmt = $pdo->prepare("SELECT id FROM country WHERE key = ?");
    $countryStmt->execute([$ip[1]]);
    $countryId = $countryStmt->fetchColumn();
    
    $ispStmt = $pdo->prepare("SELECT id FROM isp WHERE title = ?");
    $ispStmt->execute([$ip[2]]);
    $ispId = $ispStmt->fetchColumn();
    
    $stmt = $pdo->prepare("INSERT INTO ip (title, country, isp, api, fraud, updated) VALUES (?, ?, ?, ?, 0, NOW()) ON CONFLICT DO NOTHING");
    $stmt->execute([$ip[0], $countryId, $ispId, $apiKeyId]);
}

echo "Inserting users and events...\n";
$eventsCreated = 0;

foreach ($users as $index => $user) {
    // Insert email
    $domainId = ($index % count($domains)) + 1;
    $stmt = $pdo->prepare("INSERT INTO email (title, domain, api, fraud, updated) VALUES (?, ?, ?, 0, NOW()) ON CONFLICT (title) DO UPDATE SET updated = NOW() RETURNING id");
    $stmt->execute([$user[1], $domainId, $apiKeyId]);
    $emailId = $stmt->fetchColumn();
    
    // Insert phone
    $stmt = $pdo->prepare("INSERT INTO phone (title, api, fraud, updated) VALUES (?, ?, 0, NOW()) ON CONFLICT (title) DO UPDATE SET updated = NOW() RETURNING id");
    $stmt->execute([$user[4], $apiKeyId]);
    $phoneId = $stmt->fetchColumn();
    
    // Get IP ID
    $ipIndex = $index % count($ips);
    $stmt = $pdo->prepare("SELECT id FROM ip WHERE title = ?");
    $stmt->execute([$ips[$ipIndex][0]]);
    $ipId = $stmt->fetchColumn();
    
    // Insert user (account)
    $userCreated = date('Y-m-d H:i:s', strtotime('-' . rand(30, 365) . ' days'));
    $stmt = $pdo->prepare("
        INSERT INTO account (firstname, lastname, api, fraud, updated, created) 
        VALUES (?, ?, ?, 0, NOW(), ?) 
        RETURNING id
    ");
    $stmt->execute([$user[2], $user[3], $apiKeyId, $userCreated]);
    $accountId = $stmt->fetchColumn();
    
    // Create 10-15 events for each user
    $numEvents = rand(10, 15);
    for ($i = 0; $i < $numEvents; $i++) {
        $eventTime = date('Y-m-d H:i:s', strtotime('-' . rand(0, 30) . ' days -' . rand(0, 23) . ' hours'));
        $url = $urls[array_rand($urls)];
        $eventType = $eventTypes[array_rand($eventTypes)];
        
        $stmt = $pdo->prepare("
            INSERT INTO event (
                account, email, phone, ip, url, firstname, lastname, 
                api, type, created, updated, reviewed, fraud
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, NOW(), FALSE, 0
            )
        ");
        
        $stmt->execute([
            $accountId, $emailId, $phoneId, $ipId, $url, $user[2], $user[3],
            $apiKeyId, $eventType, $eventTime
        ]);
        
        $eventsCreated++;
        if ($eventsCreated % 10 == 0) {
            echo ".";
        }
    }
}

echo "\n\n=== Summary ===\n";
echo "✓ Users created: " . count($users) . "\n";
echo "✓ Events created: $eventsCreated\n";
echo "✓ IP addresses: " . count($ips) . "\n";
echo "✓ Domains: " . count($domains) . "\n";
echo "✓ Countries: " . count($countries) . "\n";
echo "✓ ISPs: " . count($isps) . "\n\n";

echo "🎉 Sample data generation complete!\n";
echo "\nNow refresh your dashboard at http://127.0.0.1:8000/\n";
echo "You should see data in all sections:\n";
echo "  - Dashboard: User statistics and charts\n";
echo "  - Events: List of all events\n";
echo "  - Users: List of registered users\n";
echo "  - IP Addresses: List of IP addresses\n";
echo "  - Countries: Geographic distribution\n";
echo "  - Networks: ISP information\n";
echo "  - Resources: Domains and emails\n\n";
?>
