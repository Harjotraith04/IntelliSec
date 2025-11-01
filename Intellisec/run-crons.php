<?php
/**
 * Manual Cron Job Runner for Tirreno
 * This processes the events that were sent to the sensor
 */

// Change to the project directory
chdir(__DIR__);

// Load the Fat-Free Framework
$f3 = require(__DIR__ . '/app/inc.php');

echo "Running Tirreno Cron Jobs to Process Events...\n";
echo "==============================================\n\n";

// 1. Gather new events batch
echo "[1/5] Gathering new events...\n";
try {
    $batchedNewEvents = new \Crons\BatchedNewEvents();
    $batchedNewEvents->gatherNewEventsBatch();
    echo "✓ New events gathered\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// 2. Calculate totals
echo "[2/5] Calculating totals...\n";
try {
    $totals = new \Crons\Totals();
    $totals->calculateTotals();
    echo "✓ Totals calculated\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// 3. Process risk scores
echo "[3/5] Processing risk scores...\n";
try {
    $riskScore = new \Crons\RiskScoreQueueHandler();
    $riskScore->processQueue();
    echo "✓ Risk scores processed\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// 4. Process blacklist
echo "[4/5] Processing blacklist...\n";
try {
    $blacklist = new \Crons\BlacklistQueueHandler();
    $blacklist->processQueue();
    echo "✓ Blacklist processed\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// 5. Process enrichment
echo "[5/5] Processing enrichment...\n";
try {
    $enrichment = new \Crons\EnrichmentQueueHandler();
    $enrichment->processQueue();
    echo "✓ Enrichment processed\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

echo "==============================================\n";
echo "✅ All cron jobs completed!\n";
echo "Refresh your dashboard now: http://127.0.0.1:8000/\n";
?>
