<?php
/**
 * Test script for Scanner functionality
 * Run with: php test_scanner.php
 */

// Include the F3 framework
require_once 'libs/bcosca/fatfree/lib/base.php';

$f3 = \Base::instance();

// Load config
$f3->config('config/config.ini');
$f3->config('config/routes.ini');

// Test database connection
try {
    $db = new \DB\SQL(
        'pgsql:host=localhost;port=5432;dbname=tirreno',
        'postgres',
        ''
    );
    
    echo "✓ Database connection successful\n";
    
    // Test if scanner tables exist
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
        'attack_path_vulnerabilities',
        'chat_history'
    ];
    
    echo "\nChecking scanner tables:\n";
    foreach ($tables as $table) {
        $result = $db->exec("SELECT COUNT(*) as count FROM $table");
        if ($result) {
            echo "✓ $table: " . $result[0]['count'] . " records\n";
        } else {
            echo "✗ $table: NOT FOUND\n";
        }
    }
    
    // Test vulnerability statistics query
    echo "\n Testing vulnerability statistics query:\n";
    $query = "
        SELECT 
            COUNT(*) as total_vulnerabilities,
            COUNT(CASE WHEN v.severity = 'Critical' THEN 1 END) as critical_count,
            COUNT(CASE WHEN v.severity = 'High' THEN 1 END) as high_count,
            COUNT(CASE WHEN v.severity = 'Medium' THEN 1 END) as medium_count,
            COUNT(CASE WHEN v.severity = 'Low' THEN 1 END) as low_count,
            COUNT(CASE WHEN v.is_exploitable = TRUE THEN 1 END) as exploitable_count
        FROM vulnerabilities v
        JOIN scan_targets st ON v.target_id = st.id
        WHERE st.key = 1 AND v.status IN ('Open', 'In Progress')
    ";
    
    $result = $db->exec($query);
    if ($result) {
        echo "✓ Vulnerability stats:\n";
        print_r($result[0]);
    } else {
        echo "✗ Query failed\n";
    }
    
    echo "\n✅ All tests completed!\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
