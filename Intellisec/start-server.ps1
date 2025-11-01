# Tirreno Development Server Starter
# This script starts the PHP built-in web server for local development

Write-Host "======================================" -ForegroundColor Cyan
Write-Host "  Tirreno Development Server" -ForegroundColor Cyan
Write-Host "======================================" -ForegroundColor Cyan
Write-Host ""

# Get the directory where this script is located
$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path

# Change to project directory
Set-Location $projectRoot

# Check if PHP is available
try {
    $phpVersion = php --version 2>&1 | Select-Object -First 1
    Write-Host "✓ PHP Found: $phpVersion" -ForegroundColor Green
} catch {
    Write-Host "✗ ERROR: PHP not found in PATH" -ForegroundColor Red
    Write-Host "  Please install PHP and add it to your PATH" -ForegroundColor Yellow
    Write-Host "  See SETUP_WINDOWS.md for installation instructions" -ForegroundColor Yellow
    Write-Host ""
    pause
    exit 1
}

# Check if router.php exists
if (-not (Test-Path ".\router.php")) {
    Write-Host "✗ ERROR: router.php not found" -ForegroundColor Red
    Write-Host "  This file should be in the project root directory" -ForegroundColor Yellow
    Write-Host ""
    pause
    exit 1
}

Write-Host "✓ Router file found" -ForegroundColor Green
Write-Host ""

# Display server information
Write-Host "Starting server..." -ForegroundColor Yellow
Write-Host ""
Write-Host "Server will be available at:" -ForegroundColor White
Write-Host "  → http://127.0.0.1:8000/" -ForegroundColor Cyan
Write-Host ""
Write-Host "First time setup:" -ForegroundColor White
Write-Host "  → http://127.0.0.1:8000/install/" -ForegroundColor Cyan
Write-Host ""
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow
Write-Host ""
Write-Host "======================================" -ForegroundColor Cyan
Write-Host ""

# Start the PHP built-in server
php -S 127.0.0.1:8000 router.php
