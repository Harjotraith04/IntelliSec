<?php
/**
 * Router script for PHP built-in web server
 * 
 * This file enables the PHP built-in server to properly handle routing
 * and serve static files, emulating Apache's .htaccess behavior.
 * 
 * Usage:
 *   php -S 127.0.0.1:8000 router.php
 */

if (php_sapi_name() === 'cli-server') {
    $url = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . $url['path'];
    
    // Special handling for /sensor/ endpoint
    if (strpos($url['path'], '/sensor') === 0) {
        require __DIR__ . '/sensor/index.php';
        return true;
    }
    
    // If the requested path is a file that exists, serve it directly
    if (is_file($file)) {
        return false;
    }
}

// Otherwise, route all requests through index.php
require __DIR__ . '/index.php';
