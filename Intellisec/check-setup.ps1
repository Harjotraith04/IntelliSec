# Tirreno Setup Verification Script
# This script checks if all requirements are met before running Tirreno

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Tirreno Setup Verification" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$allGood = $true

# Check PHP
Write-Host "Checking PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php --version 2>&1 | Select-Object -First 1
    if ($phpVersion -match "PHP (\d+\.\d+)") {
        $version = [version]$matches[1]
        if ($version -ge [version]"8.0") {
            Write-Host "  ✓ PHP $version installed" -ForegroundColor Green
        } else {
            Write-Host "  ✗ PHP $version is too old (need 8.0+)" -ForegroundColor Red
            $allGood = $false
        }
    }
} catch {
    Write-Host "  ✗ PHP not found" -ForegroundColor Red
    Write-Host "    Install PHP 8.0+ (see SETUP_WINDOWS.md)" -ForegroundColor Yellow
    $allGood = $false
}

# Check PHP Extensions
Write-Host ""
Write-Host "Checking PHP Extensions..." -ForegroundColor Yellow
$requiredExtensions = @('pdo', 'pdo_pgsql', 'pgsql', 'curl', 'mbstring')
try {
    $loadedExtensions = php -m 2>&1
    foreach ($ext in $requiredExtensions) {
        if ($loadedExtensions -match $ext) {
            Write-Host "  ✓ $ext" -ForegroundColor Green
        } else {
            Write-Host "  ✗ $ext (missing)" -ForegroundColor Red
            Write-Host "    Enable in php.ini: extension=$ext" -ForegroundColor Yellow
            $allGood = $false
        }
    }
} catch {
    Write-Host "  ✗ Cannot check extensions (PHP not working)" -ForegroundColor Red
    $allGood = $false
}

# Check PostgreSQL
Write-Host ""
Write-Host "Checking PostgreSQL..." -ForegroundColor Yellow
try {
    $pgVersion = psql --version 2>&1 | Select-Object -First 1
    if ($pgVersion -match "(\d+\.\d+)") {
        $version = [version]$matches[1]
        if ($version -ge [version]"12.0") {
            Write-Host "  ✓ PostgreSQL $version installed" -ForegroundColor Green
        } else {
            Write-Host "  ✗ PostgreSQL $version is too old (need 12.0+)" -ForegroundColor Red
            $allGood = $false
        }
    }
} catch {
    Write-Host "  ✗ PostgreSQL not found" -ForegroundColor Red
    Write-Host "    Install PostgreSQL 12+ (see SETUP_WINDOWS.md)" -ForegroundColor Yellow
    $allGood = $false
}

# Check Composer (optional)
Write-Host ""
Write-Host "Checking Composer (optional)..." -ForegroundColor Yellow
try {
    $composerVersion = composer --version 2>&1 | Select-Object -First 1
    Write-Host "  ✓ Composer installed" -ForegroundColor Green
    Write-Host "    $composerVersion" -ForegroundColor Gray
} catch {
    Write-Host "  ⚠ Composer not found (optional)" -ForegroundColor Yellow
    Write-Host "    App will use bundled libraries" -ForegroundColor Gray
}

# Check Project Files
Write-Host ""
Write-Host "Checking Project Files..." -ForegroundColor Yellow

$requiredFiles = @(
    "index.php",
    "router.php",
    "composer.json",
    "config\config.ini"
)

foreach ($file in $requiredFiles) {
    if (Test-Path $file) {
        Write-Host "  ✓ $file" -ForegroundColor Green
    } else {
        Write-Host "  ✗ $file (missing)" -ForegroundColor Red
        $allGood = $false
    }
}

# Check config directory
if (Test-Path "config") {
    $configWritable = $true
    try {
        $testFile = "config\test_write.tmp"
        "test" | Out-File $testFile -ErrorAction Stop
        Remove-Item $testFile -ErrorAction SilentlyContinue
        Write-Host "  ✓ config\ directory writable" -ForegroundColor Green
    } catch {
        Write-Host "  ✗ config\ directory not writable" -ForegroundColor Red
        Write-Host "    Run PowerShell as Administrator" -ForegroundColor Yellow
        $allGood = $false
    }
}

# Check if already configured
Write-Host ""
Write-Host "Checking Configuration..." -ForegroundColor Yellow
if (Test-Path "config\local\config.local.ini") {
    Write-Host "  ✓ config.local.ini exists (already configured)" -ForegroundColor Green
    Write-Host "    You can skip the installer" -ForegroundColor Gray
} else {
    Write-Host "  ⚠ Not configured yet" -ForegroundColor Yellow
    Write-Host "    Run installer at: http://127.0.0.1:8000/install/" -ForegroundColor Gray
}

# Summary
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
if ($allGood) {
    Write-Host "  ✓ All requirements met!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Next steps:" -ForegroundColor White
    Write-Host "  1. Run: .\start-server.ps1" -ForegroundColor Cyan
    Write-Host "  2. Open: http://127.0.0.1:8000/install/" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "See SETUP_WINDOWS.md for detailed instructions" -ForegroundColor Gray
} else {
    Write-Host "  ✗ Some requirements are missing" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install missing components:" -ForegroundColor Yellow
    Write-Host "  → See SETUP_WINDOWS.md for instructions" -ForegroundColor Cyan
}
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

pause
