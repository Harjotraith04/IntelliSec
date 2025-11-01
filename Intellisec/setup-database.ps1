# Database Setup Script for Tirreno
# Creates the database, user, and loads the schema

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Tirreno Database Setup" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Get the directory where this script is located
$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectRoot

# PostgreSQL paths
$pgBin = "C:\PostgreSQL\pgsql\bin"
$psqlExe = "$pgBin\psql.exe"

# Check if psql is available
if (-not (Test-Path $psqlExe)) {
    Write-Host "✗ psql not found at: $psqlExe" -ForegroundColor Red
    Write-Host "  Make sure PostgreSQL is installed" -ForegroundColor Yellow
    Write-Host ""
    pause
    exit 1
}

Write-Host "✓ PostgreSQL client found" -ForegroundColor Green
Write-Host ""

# Database configuration
$dbUser = "tirreno_user"
$dbName = "tirreno"
$dbHost = "localhost"
$dbPort = "5432"

Write-Host "Creating database and user..." -ForegroundColor Yellow
Write-Host "  Database: $dbName" -ForegroundColor Gray
Write-Host "  User: $dbUser" -ForegroundColor Gray
Write-Host ""

# Prompt for password
$dbPassword = Read-Host "Enter password for database user '$dbUser'" -AsSecureString
$dbPasswordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($dbPassword))

Write-Host ""
Write-Host "Step 1: Creating database user..." -ForegroundColor Yellow

# Create user
$createUserSQL = "CREATE USER $dbUser WITH PASSWORD '$dbPasswordPlain';"
$output = & $psqlExe -U postgres -h $dbHost -p $dbPort -c $createUserSQL 2>&1

if ($LASTEXITCODE -eq 0 -or $output -like "*already exists*") {
    if ($output -like "*already exists*") {
        Write-Host "  ⚠ User already exists (OK)" -ForegroundColor Yellow
    } else {
        Write-Host "  ✓ User created" -ForegroundColor Green
    }
} else {
    Write-Host "  ✗ Failed to create user" -ForegroundColor Red
    Write-Host "  $output" -ForegroundColor Gray
}

Write-Host ""
Write-Host "Step 2: Creating database..." -ForegroundColor Yellow

# Create database
$createDbSQL = "CREATE DATABASE $dbName OWNER $dbUser;"
$output = & $psqlExe -U postgres -h $dbHost -p $dbPort -c $createDbSQL 2>&1

if ($LASTEXITCODE -eq 0 -or $output -like "*already exists*") {
    if ($output -like "*already exists*") {
        Write-Host "  ⚠ Database already exists (OK)" -ForegroundColor Yellow
    } else {
        Write-Host "  ✓ Database created" -ForegroundColor Green
    }
} else {
    Write-Host "  ✗ Failed to create database" -ForegroundColor Red
    Write-Host "  $output" -ForegroundColor Gray
}

Write-Host ""
Write-Host "Step 3: Granting privileges..." -ForegroundColor Yellow

# Grant privileges
$grantSQL = "GRANT ALL PRIVILEGES ON DATABASE $dbName TO $dbUser;"
$output = & $psqlExe -U postgres -h $dbHost -p $dbPort -c $grantSQL 2>&1

if ($LASTEXITCODE -eq 0) {
    Write-Host "  ✓ Privileges granted" -ForegroundColor Green
} else {
    Write-Host "  ✗ Failed to grant privileges" -ForegroundColor Red
    Write-Host "  $output" -ForegroundColor Gray
}

Write-Host ""
Write-Host "Step 4: Loading database schema..." -ForegroundColor Yellow

# Check if install.sql exists
if (-not (Test-Path ".\install\install.sql")) {
    Write-Host "  ✗ install.sql not found" -ForegroundColor Red
    Write-Host "  Expected at: .\install\install.sql" -ForegroundColor Yellow
    Write-Host ""
    pause
    exit 1
}

# Load schema - set PGPASSWORD environment variable
$env:PGPASSWORD = $dbPasswordPlain
$output = & $psqlExe -U $dbUser -d $dbName -h $dbHost -p $dbPort -f ".\install\install.sql" 2>&1
$env:PGPASSWORD = $null

if ($LASTEXITCODE -eq 0) {
    Write-Host "  ✓ Schema loaded successfully" -ForegroundColor Green
} else {
    Write-Host "  ✗ Failed to load schema" -ForegroundColor Red
    Write-Host "  Output:" -ForegroundColor Gray
    Write-Host $output -ForegroundColor Gray
    Write-Host ""
    pause
    exit 1
}

Write-Host ""
Write-Host "Step 5: Creating configuration file..." -ForegroundColor Yellow

# Create config directory if it doesn't exist
$configDir = ".\config\local"
if (-not (Test-Path $configDir)) {
    New-Item -ItemType Directory -Force -Path $configDir | Out-Null
}

# Create config.local.ini
$configFile = "$configDir\config.local.ini"
$configContent = @"
[globals]

# Site URL
SITE=http://localhost

# Database Connection
DATABASE_URL=postgres://${dbUser}:${dbPasswordPlain}@${dbHost}:${dbPort}/${dbName}

# Security Salt (randomly generated)
PEPPER=$(-join ((48..57) + (65..90) + (97..122) | Get-Random -Count 32 | ForEach-Object {[char]$_}))

# Debug Mode (set to 0 for production)
DEBUG=1

# Optional: Admin email for notifications
# ADMIN_EMAIL=admin@example.com
"@

$configContent | Out-File -FilePath $configFile -Encoding UTF8

if (Test-Path $configFile) {
    Write-Host "  ✓ Configuration file created" -ForegroundColor Green
    Write-Host "  Location: $configFile" -ForegroundColor Gray
} else {
    Write-Host "  ✗ Failed to create configuration file" -ForegroundColor Red
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Database Setup Complete!" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Database connection details:" -ForegroundColor White
Write-Host "  → Database: $dbName" -ForegroundColor Cyan
Write-Host "  → User: $dbUser" -ForegroundColor Cyan
Write-Host "  → Password: (you just entered)" -ForegroundColor Cyan
Write-Host "  → Host: $dbHost" -ForegroundColor Cyan
Write-Host "  → Port: $dbPort" -ForegroundColor Cyan
Write-Host ""
Write-Host "Configuration saved to:" -ForegroundColor White
Write-Host "  $configFile" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor White
Write-Host "  1. Run: .\start-server.ps1" -ForegroundColor Cyan
Write-Host "  2. Open browser: http://127.0.0.1:8000/" -ForegroundColor Cyan
Write-Host "  3. Go to: http://127.0.0.1:8000/signup/" -ForegroundColor Cyan
Write-Host "  4. Create your admin account" -ForegroundColor Cyan
Write-Host ""
Write-Host "Note: You can skip the web installer since the database is already set up!" -ForegroundColor Yellow
Write-Host ""

pause
