# Complete Tirreno Setup
Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Tirreno Setup Wizard" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectRoot

# Step 1: Check PHP Extensions
Write-Host "Step 1: Checking PHP Extensions..." -ForegroundColor Yellow
$loadedExt = & C:\xampp\php\php.exe -m 2>&1
$phpOk = ($loadedExt -match "pdo_pgsql") -and ($loadedExt -match "pgsql")

if ($phpOk) {
    Write-Host "  OK - PHP extensions enabled" -ForegroundColor Green
} else {
    Write-Host "  FAIL - Extensions needed" -ForegroundColor Red
    $run = Read-Host "Enable now? (Y/N)"
    if ($run -eq "Y") {
        & .\enable-php-extensions.ps1
        Write-Host "Restart Apache and run this again" -ForegroundColor Yellow
        pause
        exit
    }
}

Write-Host ""

# Step 2: Check PostgreSQL
Write-Host "Step 2: Checking PostgreSQL..." -ForegroundColor Yellow
$pg = Get-Process -Name "postgres" -ErrorAction SilentlyContinue
if ($null -eq $pg) {
    Write-Host "  PostgreSQL not running" -ForegroundColor Yellow
    $setup = Read-Host "Setup PostgreSQL? (Y/N)"
    if ($setup -eq "Y") {
        & .\setup-postgresql.ps1
    }
} else {
    Write-Host "  OK - PostgreSQL running" -ForegroundColor Green
}

Write-Host ""

# Step 3: Database
Write-Host "Step 3: Database Setup..." -ForegroundColor Yellow
if (Test-Path ".\config\local\config.local.ini") {
    Write-Host "  OK - Database configured" -ForegroundColor Green
} else {
    Write-Host "  Database needs setup" -ForegroundColor Yellow
    $setup = Read-Host "Create database? (Y/N)"
    if ($setup -eq "Y") {
        & .\setup-database.ps1
    }
}

Write-Host ""

# Step 4: Start Server
Write-Host "Step 4: Start Server..." -ForegroundColor Yellow
$start = Read-Host "Start development server? (Y/N)"
if ($start -eq "Y") {
    Write-Host ""
    Write-Host "Server starting at http://127.0.0.1:8000/" -ForegroundColor Cyan
    Write-Host "Go to http://127.0.0.1:8000/signup/ to create account" -ForegroundColor Cyan
    Write-Host ""
    & .\start-server.ps1
} else {
    Write-Host ""
    Write-Host "Run later with: .\start-server.ps1" -ForegroundColor Cyan
    pause
}
