<?php
/**
 * Diagnostic script to check FatFree Framework variables
 */

require __DIR__ . '/libs/bcosca/fatfree-core/base.php';

$f3 = \Base::instance();

// Load config just like index.php does
$f3->config('config/config.ini');

$localConfigFile = 'config/local/config.local.ini';
if (file_exists($localConfigFile)) {
    $f3->config($localConfigFile);
}

// Set the same overrides
$f3->set('HOST', '127.0.0.1');
$f3->set('SCHEME', 'http');
$f3->set('PORT', 8000);
$f3->set('BASE', '');

echo "<h1>FatFree Framework Variables Check</h1>";
echo "<pre>";
echo "HOST: " . $f3->get('HOST') . "\n";
echo "SCHEME: " . $f3->get('SCHEME') . "\n";
echo "PORT: " . $f3->get('PORT') . "\n";
echo "BASE: '" . $f3->get('BASE') . "'\n";
echo "SITE: " . $f3->get('SITE') . "\n";
echo "\n--- Full URL Construction ---\n";
echo "Full URL would be: " . $f3->get('SCHEME') . '://' . $f3->get('HOST') . ':' . $f3->get('PORT') . $f3->get('BASE') . "/\n";

echo "\n--- $_SERVER variables ---\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'not set') . "\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'not set') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'not set') . "\n";
echo "HTTP_HOST: " . ($_SERVER['HTTP_HOST'] ?? 'not set') . "\n";

echo "</pre>";
?>
