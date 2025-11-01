# Tirreno Cron Job Runner
# This script runs background tasks for Tirreno
# Schedule this to run every 10 minutes using Task Scheduler

# Get the directory where this script is located
$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path

# Change to project directory
Set-Location $projectRoot

# Log file location
$logFile = Join-Path $projectRoot "assets\logs\cron.log"

# Ensure log directory exists
$logDir = Split-Path -Parent $logFile
if (-not (Test-Path $logDir)) {
    New-Item -ItemType Directory -Path $logDir -Force | Out-Null
}

# Log start time
$timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
Add-Content -Path $logFile -Value "`n=== Cron started at $timestamp ==="

# Run the cron job
try {
    $output = php index.php /cron 2>&1
    Add-Content -Path $logFile -Value $output
    
    if ($LASTEXITCODE -eq 0) {
        Add-Content -Path $logFile -Value "Cron completed successfully"
    } else {
        Add-Content -Path $logFile -Value "Cron exited with code: $LASTEXITCODE"
    }
} catch {
    $errorMsg = $_.Exception.Message
    Add-Content -Path $logFile -Value "ERROR: $errorMsg"
}

# Log end time
$timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
Add-Content -Path $logFile -Value "=== Cron finished at $timestamp ===`n"
