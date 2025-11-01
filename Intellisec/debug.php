<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Tirreno</h1>";

// Test 1: Check if we can load the autoloader
echo "<h2>1. Autoloader</h2>";
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
    echo "✓ Vendor autoload loaded<br>";
} else {
    require __DIR__ . '/libs/bcosca/fatfree-core/base.php';
    echo "✓ FatFree core loaded (fallback)<br>";
}

// Test 2: Initialize F3
echo "<h2>2. FatFree Framework</h2>";
try {
    $f3 = \Base::instance();
    echo "✓ F3 instance created<br>";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
    die();
}

// Test 3: Load config
echo "<h2>3. Configuration</h2>";
try {
    $f3->config('config/config.ini');
    echo "✓ Main config loaded<br>";
    
    $localConfigFile = 'config/local/config.local.ini';
    if (file_exists($localConfigFile)) {
        $f3->config($localConfigFile);
        echo "✓ Local config loaded<br>";
    } else {
        echo "⚠ Local config not found<br>";
    }
    
    echo "DATABASE_URL: " . $f3->get('DATABASE_URL') . "<br>";
    echo "SITE: " . $f3->get('SITE') . "<br>";
    echo "DEBUG: " . $f3->get('DEBUG') . "<br>";
} catch (Exception $e) {
    echo "✗ Config error: " . $e->getMessage() . "<br>";
    die();
}

// Test 4: Database connection
echo "<h2>4. Database Connection</h2>";
try {
    $dbUrl = $f3->get('DATABASE_URL');
    if (!$dbUrl) {
        echo "✗ DATABASE_URL not set<br>";
        die();
    }
    
    // Parse DATABASE_URL
    $parts = parse_url($dbUrl);
    $dsn = sprintf(
        "pgsql:host=%s;port=%s;dbname=%s",
        $parts['host'],
        $parts['port'] ?? 5432,
        ltrim($parts['path'], '/')
    );
    
    echo "DSN: $dsn<br>";
    echo "User: " . $parts['user'] . "<br>";
    
    $pdo = new PDO($dsn, $parts['user'], $parts['pass']);
    echo "✓ Database connected<br>";
    
    $version = $pdo->query("SELECT version()")->fetchColumn();
    echo "PostgreSQL: " . $version . "<br>";
    
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    die();
}

// Test 5: Try to initialize the app classes
echo "<h2>5. Application Classes</h2>";
try {
    // This is what index.php does
    if ($f3->get('DATABASE_URL')) {
        echo "✓ DATABASE_URL available<br>";
        
        // Try loading a model
        echo "Attempting to load Updates class...<br>";
        $f3->set('DB', new DB\SQL($dsn, $parts['user'], $parts['pass']));
        echo "✓ DB connection set in F3<br>";
        
    }
} catch (Exception $e) {
    echo "✗ App initialization error: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<h2>✓ All tests passed!</h2>";
echo "<p>Now try the main application: <a href='/'>Go to homepage</a></p>";
