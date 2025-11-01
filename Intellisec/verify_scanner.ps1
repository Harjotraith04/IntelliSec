# IntelliSec Scanner - Complete Verification Script
# Run this in PowerShell to verify all scanner components

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "IntelliSec Scanner - Complete Verification" -ForegroundColor Cyan
Write-Host "========================================`n" -ForegroundColor Cyan

$ErrorCount = 0
$WarningCount = 0

# 1. PHP Check
Write-Host "[1/7] Checking PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v 2>&1 | Select-String -Pattern "PHP (\d+\.\d+\.\d+)"
    if ($phpVersion) {
        Write-Host "  ✓ PHP is installed: $($phpVersion.Matches[0].Groups[1].Value)" -ForegroundColor Green
    }
} catch {
    Write-Host "  ✗ PHP not found! Please install PHP 8.2+" -ForegroundColor Red
    $ErrorCount++
}

# 2. PostgreSQL Check
Write-Host "`n[2/7] Checking PostgreSQL..." -ForegroundColor Yellow
try {
    $pgVersion = psql --version 2>&1
    if ($pgVersion) {
        Write-Host "  ✓ PostgreSQL is installed" -ForegroundColor Green
    }
} catch {
    Write-Host "  ✗ PostgreSQL not found!" -ForegroundColor Red
    $ErrorCount++
}

# 3. Scanner Files Check
Write-Host "`n[3/7] Checking Scanner Files..." -ForegroundColor Yellow

$files = @(
    @{Path="app\Controllers\Admin\Scanner\Dashboard.php"; Name="Dashboard Controller"},
    @{Path="app\Controllers\Admin\Scanner\Targets.php"; Name="Targets Controller"},
    @{Path="app\Controllers\Admin\Scanner\Vulnerabilities.php"; Name="Vulnerabilities Controller"},
    @{Path="app\Controllers\Admin\Scanner\Chatbot.php"; Name="Chatbot Controller"},
    @{Path="app\Models\Scanner\Vulnerability.php"; Name="Vulnerability Model"},
    @{Path="app\Models\Scanner\Target.php"; Name="Target Model"},
    @{Path="app\Services\GeminiAI.php"; Name="Gemini AI Service"},
    @{Path="ui\templates\scanner\dashboard.html"; Name="Dashboard Template"},
    @{Path="ui\templates\scanner\chatbot.html"; Name="Chatbot Template"}
)

foreach ($file in $files) {
    if (Test-Path $file.Path) {
        Write-Host "  ✓ $($file.Name)" -ForegroundColor Green
    } else {
        Write-Host "  ✗ $($file.Name) - MISSING!" -ForegroundColor Red
        $ErrorCount++
    }
}

# 4. Routes Check
Write-Host "`n[4/7] Checking Routes Configuration..." -ForegroundColor Yellow
if (Test-Path "config\routes.ini") {
    $routeCount = (Select-String -Path "config\routes.ini" -Pattern "/scanner" | Measure-Object).Count
    if ($routeCount -gt 0) {
        Write-Host "  ✓ Found $routeCount scanner routes" -ForegroundColor Green
    } else {
        Write-Host "  ✗ No scanner routes found!" -ForegroundColor Red
        $ErrorCount++
    }
} else {
    Write-Host "  ✗ routes.ini not found!" -ForegroundColor Red
    $ErrorCount++
}

# 5. Navigation Menu Check
Write-Host "`n[5/7] Checking Navigation Menu..." -ForegroundColor Yellow
if (Test-Path "ui\templates\parts\leftMenu.html") {
    $menuCheck = Select-String -Path "ui\templates\parts\leftMenu.html" -Pattern "Vulnerability Scanner"
    if ($menuCheck) {
        Write-Host "  ✓ Scanner menu item found in navigation" -ForegroundColor Green
        
        # Check submenu
        $submenuCount = (Select-String -Path "ui\templates\parts\leftMenu.html" -Pattern "submenu" | Measure-Object).Count
        if ($submenuCount -gt 0) {
            Write-Host "  ✓ Submenu styling present" -ForegroundColor Green
        } else {
            Write-Host "  ⚠ Submenu styling might be missing" -ForegroundColor Yellow
            $WarningCount++
        }
    } else {
        Write-Host "  ✗ Scanner menu item not found!" -ForegroundColor Red
        $ErrorCount++
    }
} else {
    Write-Host "  ✗ leftMenu.html not found!" -ForegroundColor Red
    $ErrorCount++
}

# 6. Database Check
Write-Host "`n[6/7] Testing Database Connection..." -ForegroundColor Yellow
try {
    $targetCount = psql -U tirreno_user -d tirreno -t -c "SELECT COUNT(*) FROM scan_targets;" 2>$null
    $vulnCount = psql -U tirreno_user -d tirreno -t -c "SELECT COUNT(*) FROM vulnerabilities;" 2>$null
    
    if ($targetCount -and $vulnCount) {
        Write-Host "  ✓ Database connection successful" -ForegroundColor Green
        Write-Host "    - Scan Targets: $($targetCount.Trim())" -ForegroundColor Cyan
        Write-Host "    - Vulnerabilities: $($vulnCount.Trim())" -ForegroundColor Cyan
        
        # Check vulnerability distribution
        Write-Host "`n  Vulnerability Distribution:" -ForegroundColor Cyan
        $vulnStats = psql -U tirreno_user -d tirreno -t -c "SELECT severity, COUNT(*) FROM vulnerabilities GROUP BY severity ORDER BY severity;" 2>$null
        if ($vulnStats) {
            $vulnStats | ForEach-Object {
                if ($_.Trim()) {
                    Write-Host "    $_" -ForegroundColor White
                }
            }
        }
    }
} catch {
    Write-Host "  ⚠ Could not connect to database" -ForegroundColor Yellow
    Write-Host "    Run install scripts in psql:" -ForegroundColor Yellow
    Write-Host "      \i install/vulnerability_scanner.sql" -ForegroundColor Gray
    Write-Host "      \i install/vulnerability_scanner_data.sql" -ForegroundColor Gray
    $WarningCount++
}

# 7. Server Status Check
Write-Host "`n[7/7] Checking PHP Server Status..." -ForegroundColor Yellow
$serverRunning = Get-NetTCPConnection -LocalPort 8000 -ErrorAction SilentlyContinue
if ($serverRunning) {
    Write-Host "  ✓ Server is running on port 8000" -ForegroundColor Green
    Write-Host "    Access at: http://127.0.0.1:8000" -ForegroundColor Cyan
} else {
    Write-Host "  ⚠ Server not running on port 8000" -ForegroundColor Yellow
    Write-Host "    To start: php -S 127.0.0.1:8000" -ForegroundColor Gray
    $WarningCount++
}

# Summary
Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "Verification Complete!" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

if ($ErrorCount -eq 0 -and $WarningCount -eq 0) {
    Write-Host "`n✓ All checks passed! Scanner is ready." -ForegroundColor Green
} elseif ($ErrorCount -eq 0) {
    Write-Host "`n⚠ $WarningCount warnings found (non-critical)" -ForegroundColor Yellow
} else {
    Write-Host "`n✗ $ErrorCount errors found!" -ForegroundColor Red
    if ($WarningCount -gt 0) {
        Write-Host "⚠ $WarningCount warnings found" -ForegroundColor Yellow
    }
}

Write-Host "`nNext Steps:" -ForegroundColor Yellow
Write-Host "  1. Start server (if not running): php -S 127.0.0.1:8000" -ForegroundColor Gray
Write-Host "  2. Login at: http://127.0.0.1:8000" -ForegroundColor Gray
Write-Host "  3. Access scanner: http://127.0.0.1:8000/scanner" -ForegroundColor Gray
Write-Host "  4. Clear browser cache (Ctrl+Shift+Delete)" -ForegroundColor Gray
Write-Host "`nFor detailed troubleshooting: COMPLETE_SETUP_GUIDE.md" -ForegroundColor Cyan
Write-Host ""
