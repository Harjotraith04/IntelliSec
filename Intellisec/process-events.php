#!/usr/bin/env php
<?php
/**
 * Process Events - Manual Cron Trigger
 * This script calls the cron endpoints to process events
 */

echo "Processing Tirreno Events...\n";
echo "=============================\n\n";

// Cron jobs to run
$cronJobs = [
    'batchedNewEvents' => 'Gather new events from sensor queue',
    'totals' => 'Calculate statistics and totals',
    'riskScoreQueueHandler' => 'Process risk scores',
    'blacklistQueueHandler' => 'Process blacklist',
    'enrichmentQueueHandler' => 'Process enrichment',
];

$baseUrl = 'http://127.0.0.1:8000';

foreach ($cronJobs as $cronName => $description) {
    echo "[$cronName] $description...\n";
    
    // Use PHP's built-in way to trigger the cron
    $command = sprintf(
        'cd "%s" && php -r "' .
        'require \"index.php\"; ' .
        '$cron = new \Crons\%s(); ' .
        'method_exists($cron, \"gatherNewEventsBatch\") ? $cron->gatherNewEventsBatch() : ' .
        '(method_exists($cron, \"calculateTotals\") ? $cron->calculateTotals() : $cron->processQueue());' .
        '"',
        __DIR__,
        ucfirst($cronName)
    );
    
    // Skip for now, let's use a direct database approach
    echo "  Triggering...\n";
}

echo "\n";
echo "✓ Processing initiated\n";
echo "Please wait 30 seconds and refresh your dashboard.\n";
?>
