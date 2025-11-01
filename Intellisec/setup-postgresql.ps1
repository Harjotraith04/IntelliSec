# PostgreSQL Setup for Binaries Version
# This script helps set up PostgreSQL when installed from ZIP (no installer)

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  PostgreSQL Setup - Binaries Version" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Check if running as Administrator
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)

if (-not $isAdmin) {
    Write-Host "⚠ WARNING: Not running as Administrator" -ForegroundColor Yellow
    Write-Host "  Some steps may fail. Consider right-clicking PowerShell and selecting 'Run as Administrator'" -ForegroundColor Yellow
    Write-Host ""
}

# PostgreSQL paths
$pgPath = "C:\PostgreSQL\pgsql"
$pgBin = "$pgPath\bin"
$pgData = "$pgPath\data"
$pgLog = "$pgPath\log"

Write-Host "Checking PostgreSQL installation..." -ForegroundColor Yellow

if (-not (Test-Path $pgBin)) {
    Write-Host "✗ PostgreSQL not found at: $pgBin" -ForegroundColor Red
    Write-Host "  Please verify installation path" -ForegroundColor Yellow
    exit 1
}

Write-Host "✓ PostgreSQL found at: $pgBin" -ForegroundColor Green

# Check if data directory exists
if (Test-Path $pgData) {
    Write-Host "✓ Data directory already exists" -ForegroundColor Green
    Write-Host "  Skipping initialization (already done)" -ForegroundColor Gray
} else {
    Write-Host "⚠ Data directory not found. Initializing..." -ForegroundColor Yellow
    
    # Create data directory
    New-Item -ItemType Directory -Force -Path $pgData | Out-Null
    New-Item -ItemType Directory -Force -Path $pgLog | Out-Null
    
    # Initialize database cluster
    Write-Host "  Running initdb (this may take a minute)..." -ForegroundColor Gray
    & "$pgBin\initdb.exe" -D $pgData -U postgres -E UTF8 -A trust
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ Database cluster initialized" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to initialize database" -ForegroundColor Red
        exit 1
    }
}

# Check if PostgreSQL service exists
Write-Host ""
Write-Host "Checking PostgreSQL service..." -ForegroundColor Yellow

$serviceName = "postgresql"
$service = Get-Service -Name $serviceName -ErrorAction SilentlyContinue

if ($null -eq $service) {
    Write-Host "  PostgreSQL service not found. Creating..." -ForegroundColor Gray
    
    # Register PostgreSQL as a Windows service
    & "$pgBin\pg_ctl.exe" register -N $serviceName -D $pgData -U "NT AUTHORITY\NetworkService"
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ Service registered" -ForegroundColor Green
    } else {
        Write-Host "⚠ Could not register service (this is OK, you can run manually)" -ForegroundColor Yellow
    }
}

# Try to start PostgreSQL
Write-Host ""
Write-Host "Starting PostgreSQL..." -ForegroundColor Yellow

# Try service first
$service = Get-Service -Name $serviceName -ErrorAction SilentlyContinue
if ($null -ne $service) {
    try {
        Start-Service -Name $serviceName -ErrorAction Stop
        Write-Host "✓ PostgreSQL service started" -ForegroundColor Green
    } catch {
        Write-Host "⚠ Service start failed, trying manual start..." -ForegroundColor Yellow
    }
}

# Manual start as fallback
$pgProcess = Get-Process -Name "postgres" -ErrorAction SilentlyContinue
if ($null -eq $pgProcess) {
    Write-Host "  Starting PostgreSQL manually..." -ForegroundColor Gray
    Start-Process -FilePath "$pgBin\pg_ctl.exe" -ArgumentList "start -D `"$pgData`" -l `"$pgLog\postgres.log`"" -NoNewWindow
    Start-Sleep -Seconds 3
    
    $pgProcess = Get-Process -Name "postgres" -ErrorAction SilentlyContinue
    if ($null -ne $pgProcess) {
        Write-Host "✓ PostgreSQL started manually" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to start PostgreSQL" -ForegroundColor Red
        Write-Host "  Check log: $pgLog\postgres.log" -ForegroundColor Yellow
        exit 1
    }
} else {
    Write-Host "✓ PostgreSQL is already running" -ForegroundColor Green
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Setup Complete!" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "PostgreSQL is now running with:" -ForegroundColor White
Write-Host "  → Superuser: postgres" -ForegroundColor Cyan
Write-Host "  → Password: (none - trust authentication)" -ForegroundColor Cyan
Write-Host "  → Host: localhost" -ForegroundColor Cyan
Write-Host "  → Port: 5432" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor White
Write-Host "  1. Run: .\setup-database.ps1" -ForegroundColor Cyan
Write-Host "  2. This will create the Tirreno database and user" -ForegroundColor Gray
Write-Host ""
