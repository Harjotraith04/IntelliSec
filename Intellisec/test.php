<?php
// Simple test to check if everything is working

echo "<h1>Tirreno Diagnostics</h1>";

echo "<h2>PHP Info</h2>";
echo "PHP Version: " . phpversion() . "<br>";

echo "<h2>Extensions</h2>";
echo "PDO: " . (extension_loaded('pdo') ? '✓' : '✗') . "<br>";
echo "pdo_pgsql: " . (extension_loaded('pdo_pgsql') ? '✓' : '✗') . "<br>";
echo "pgsql: " . (extension_loaded('pgsql') ? '✓' : '✗') . "<br>";

echo "<h2>Database Connection</h2>";
try {
    $dsn = "pgsql:host=localhost;port=5432;dbname=tirreno";
    $pdo = new PDO($dsn, 'tirreno_user', 'tirreno123');
    echo "Database connection: ✓ SUCCESS<br>";
    
    // Test query
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "PostgreSQL version: " . $version . "<br>";
    
} catch (Exception $e) {
    echo "Database connection: ✗ FAILED<br>";
    echo "Error: " . $e->getMessage() . "<br>";
}

echo "<h2>Files</h2>";
echo "index.php exists: " . (file_exists(__DIR__ . '/index.php') ? '✓' : '✗') . "<br>";
echo "config.ini exists: " . (file_exists(__DIR__ . '/config/config.ini') ? '✓' : '✗') . "<br>";
echo "config.local.ini exists: " . (file_exists(__DIR__ . '/config/local/config.local.ini') ? '✓' : '✗') . "<br>";

echo "<h2>Config Content</h2>";
if (file_exists(__DIR__ . '/config/local/config.local.ini')) {
    echo "<pre>" . htmlspecialchars(file_get_contents(__DIR__ . '/config/local/config.local.ini')) . "</pre>";
}
