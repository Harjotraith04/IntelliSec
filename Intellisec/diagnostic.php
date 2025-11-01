<?php
/**
 * Diagnostic Page - Tests All Scanner Components
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<html><head><title>Scanner Diagnostics</title>";
echo "<style>body{font-family:Arial;padding:20px;background:#1a1a1a;color:#fff;}";
echo "h2{color:#4CAF50;border-bottom:2px solid #4CAF50;padding-bottom:5px;}";
echo ".success{color:#4CAF50;} .error{color:#f44336;} .info{color:#2196F3;}";
echo "pre{background:#2a2a2a;padding:10px;border-radius:5px;overflow:auto;}</style></head><body>";

echo "<h1>🔍 IntelliSec Scanner Diagnostics</h1>";

// 1. PHP Environment
echo "<h2>1. PHP Environment</h2>";
echo "<div class='success'>✓ PHP Version: " . PHP_VERSION . "</div>";
echo "<div class='info'>Server API: " . php_sapi_name() . "</div>";
echo "<div class='info'>Current Directory: " . getcwd() . "</div>";

// 2. File Structure
echo "<h2>2. Scanner Files Check</h2>";
$files = [
    'app/Controllers/Admin/Scanner/Dashboard.php',
    'app/Controllers/Admin/Scanner/Targets.php',
    'app/Controllers/Admin/Scanner/Scans.php',
    'app/Controllers/Admin/Scanner/Vulnerabilities.php',
    'app/Controllers/Admin/Scanner/AttackPaths.php',
    'app/Controllers/Admin/Scanner/Reports.php',
    'app/Controllers/Admin/Scanner/Chatbot.php',
    'app/Models/Scanner/Target.php',
    'app/Models/Scanner/Scan.php',
    'app/Models/Scanner/Vulnerability.php',
    'app/Services/GeminiAI.php',
    'ui/templates/scanner/dashboard.html',
    'ui/templates/scanner/targets.html',
    'ui/templates/scanner/scans.html',
    'ui/templates/scanner/vulnerabilities.html',
    'ui/templates/scanner/attack_paths.html',
    'ui/templates/scanner/reports.html',
    'ui/templates/scanner/chatbot.html',
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<div class='success'>✓ $file</div>";
    } else {
        echo "<div class='error'>✗ $file (MISSING)</div>";
    }
}

// 3. Database Connection
echo "<h2>3. Database Connection</h2>";
require_once 'config/config.ini';

$dbConfig = parse_ini_file('config/config.ini', true);
if (isset($dbConfig['DB'])) {
    $dbInfo = $dbConfig['DB'];
    echo "<div class='info'>Host: " . ($dbInfo['host'] ?? 'N/A') . "</div>";
    echo "<div class='info'>Database: " . ($dbInfo['name'] ?? 'N/A') . "</div>";
    echo "<div class='info'>Port: " . ($dbInfo['port'] ?? '5432') . "</div>";
    
    try {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $dbInfo['host'] ?? 'localhost',
            $dbInfo['port'] ?? 5432,
            $dbInfo['name'] ?? 'tirreno'
        );
        
        $pdo = new PDO(
            $dsn,
            $dbInfo['user'] ?? 'postgres',
            $dbInfo['pass'] ?? ''
        );
        
        echo "<div class='success'>✓ Database connection successful!</div>";
        
        // Test scanner tables
        echo "<h3>Scanner Tables Check:</h3>";
        $tables = [
            'scan_targets',
            'scans',
            'vulnerabilities',
            'cve_database',
            'remediation',
            'attack_paths',
            'scan_results',
            'threat_intelligence',
            'scan_schedules',
            'scan_reports',
            'scanner_tools',
            'chat_history'
        ];
        
        foreach ($tables as $table) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "<div class='success'>✓ $table: $count rows</div>";
        }
        
        // Test vulnerability stats
        echo "<h3>Vulnerability Statistics:</h3>";
        $stmt = $pdo->query("
            SELECT 
                severity,
                COUNT(*) as count
            FROM vulnerabilities
            GROUP BY severity
            ORDER BY 
                CASE severity 
                    WHEN 'Critical' THEN 1 
                    WHEN 'High' THEN 2 
                    WHEN 'Medium' THEN 3 
                    WHEN 'Low' THEN 4 
                END
        ");
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<div class='info'>" . $row['severity'] . ": " . $row['count'] . "</div>";
        }
        
    } catch (PDOException $e) {
        echo "<div class='error'>✗ Database Error: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<div class='error'>✗ Database configuration not found</div>";
}

// 4. Routes Check
echo "<h2>4. Routes Configuration</h2>";
if (file_exists('config/routes.ini')) {
    $routes = file('config/routes.ini');
    $scannerRoutes = array_filter($routes, function($line) {
        return strpos($line, '/scanner') !== false && strpos($line, 'GET') !== false;
    });
    
    echo "<div class='success'>✓ Found " . count($scannerRoutes) . " scanner routes</div>";
    echo "<pre>" . implode('', array_slice($scannerRoutes, 0, 10)) . "</pre>";
} else {
    echo "<div class='error'>✗ routes.ini not found</div>";
}

// 5. Test F3 Framework
echo "<h2>5. Fat-Free Framework Test</h2>";
if (file_exists('libs/bcosca/fatfree-core/base.php')) {
    echo "<div class='success'>✓ F3 Framework found</div>";
    
    try {
        require_once 'libs/bcosca/fatfree-core/base.php';
        $f3 = \Base::instance();
        echo "<div class='success'>✓ F3 instance created</div>";
        echo "<div class='info'>F3 Version: " . $f3->get('VERSION') . "</div>";
        
        // Test route mapping
        $f3->config('config/routes.ini');
        echo "<div class='success'>✓ Routes loaded successfully</div>";
        
        // Check if scanner route exists
        $routes = $f3->get('ROUTES');
        if (isset($routes['/scanner'])) {
            $routeInfo = $routes['/scanner'];
            $handler = is_array($routeInfo) && isset($routeInfo[3]) ? $routeInfo[3][0] : 'Unknown';
            echo "<div class='success'>✓ /scanner route mapped to: " . $handler . "</div>";
        } else {
            echo "<div class='error'>✗ /scanner route not found in F3</div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='error'>✗ F3 Error: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<div class='error'>✗ F3 Framework not found</div>";
}

// 6. Session & Auth Check
echo "<h2>6. Session Status</h2>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<div class='success'>✓ Session is active</div>";
    echo "<div class='info'>Session ID: " . session_id() . "</div>";
} else {
    echo "<div class='info'>Session not started (normal for diagnostic page)</div>";
}

// 7. Quick Access Links
echo "<h2>7. Quick Access Links</h2>";
echo "<div style='margin-top:20px;'>";
echo "<a href='/scanner' style='color:#4CAF50;margin-right:20px;'>➜ Scanner Dashboard</a>";
echo "<a href='/scanner/targets' style='color:#4CAF50;margin-right:20px;'>➜ Targets</a>";
echo "<a href='/scanner/vulnerabilities' style='color:#4CAF50;margin-right:20px;'>➜ Vulnerabilities</a>";
echo "<a href='/scanner/chatbot' style='color:#4CAF50;'>➜ AI Chatbot</a>";
echo "</div>";

echo "<hr style='margin-top:30px;border-color:#4CAF50;'>";
echo "<p style='color:#888;'>Diagnostic completed at " . date('Y-m-d H:i:s') . "</p>";
echo "</body></html>";
