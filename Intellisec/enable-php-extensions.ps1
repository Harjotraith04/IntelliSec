# PHP PostgreSQL Extension Enabler for XAMPP
# This script helps enable PostgreSQL extensions in PHP

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  PHP PostgreSQL Extension Setup" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$phpIniPath = "C:\xampp\php\php.ini"

# Check if running as Administrator
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)

if (-not $isAdmin) {
    Write-Host "⚠ WARNING: Not running as Administrator" -ForegroundColor Yellow
    Write-Host "  You may not be able to modify php.ini" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "To run as Administrator:" -ForegroundColor White
    Write-Host "  1. Right-click PowerShell" -ForegroundColor Cyan
    Write-Host "  2. Select 'Run as Administrator'" -ForegroundColor Cyan
    Write-Host "  3. Navigate to this folder and run this script again" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Press Enter to continue anyway (manual edit instructions will be shown)..." -ForegroundColor Yellow
    Read-Host
}

Write-Host "Checking PHP installation..." -ForegroundColor Yellow

if (-not (Test-Path $phpIniPath)) {
    Write-Host "✗ php.ini not found at: $phpIniPath" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please locate your php.ini file and edit it manually:" -ForegroundColor Yellow
    Write-Host "  1. Open php.ini in Notepad" -ForegroundColor Cyan
    Write-Host "  2. Find lines with 'extension=pdo_pgsql' and 'extension=pgsql'" -ForegroundColor Cyan
    Write-Host "  3. Remove the semicolon (;) from the start of those lines" -ForegroundColor Cyan
    Write-Host "  4. If they don't exist, add them to the extensions section" -ForegroundColor Cyan
    Write-Host "  5. Save and restart Apache" -ForegroundColor Cyan
    Write-Host ""
    pause
    exit 1
}

Write-Host "✓ Found php.ini at: $phpIniPath" -ForegroundColor Green
Write-Host ""

# Check current extensions
Write-Host "Checking loaded extensions..." -ForegroundColor Yellow
$loadedExtensions = & C:\xampp\php\php.exe -m 2>&1

$needsUpdate = $false

if ($loadedExtensions -match "pdo_pgsql") {
    Write-Host "  ✓ pdo_pgsql is loaded" -ForegroundColor Green
} else {
    Write-Host "  ✗ pdo_pgsql is NOT loaded" -ForegroundColor Red
    $needsUpdate = $true
}

if ($loadedExtensions -match "pgsql") {
    Write-Host "  ✓ pgsql is loaded" -ForegroundColor Green
} else {
    Write-Host "  ✗ pgsql is NOT loaded" -ForegroundColor Red
    $needsUpdate = $true
}

Write-Host ""

if (-not $needsUpdate) {
    Write-Host "✓ All required extensions are already loaded!" -ForegroundColor Green
    Write-Host ""
    pause
    exit 0
}

Write-Host "Extensions need to be enabled in php.ini" -ForegroundColor Yellow
Write-Host ""

# Try to enable automatically
if ($isAdmin) {
    Write-Host "Attempting automatic configuration..." -ForegroundColor Yellow
    
    try {
        # Read php.ini
        $content = Get-Content $phpIniPath -Raw
        $modified = $false
        
        # Enable pdo_pgsql
        if ($content -match ";extension=pdo_pgsql") {
            $content = $content -replace ";extension=pdo_pgsql", "extension=pdo_pgsql"
            $modified = $true
            Write-Host "  ✓ Enabled pdo_pgsql" -ForegroundColor Green
        } elseif ($content -notmatch "extension=pdo_pgsql") {
            # Add if not exists
            $content = $content -replace "(extension=curl)", "`$1`nextension=pdo_pgsql"
            $modified = $true
            Write-Host "  ✓ Added pdo_pgsql" -ForegroundColor Green
        }
        
        # Enable pgsql
        if ($content -match ";extension=pgsql") {
            $content = $content -replace ";extension=pgsql", "extension=pgsql"
            $modified = $true
            Write-Host "  ✓ Enabled pgsql" -ForegroundColor Green
        } elseif ($content -notmatch "extension=pgsql") {
            # Add if not exists
            $content = $content -replace "(extension=pdo_pgsql)", "`$1`nextension=pgsql"
            $modified = $true
            Write-Host "  ✓ Added pgsql" -ForegroundColor Green
        }
        
        if ($modified) {
            # Backup original
            $backupPath = "$phpIniPath.backup_$(Get-Date -Format 'yyyyMMdd_HHmmss')"
            Copy-Item $phpIniPath $backupPath
            Write-Host "  ✓ Backup created: $backupPath" -ForegroundColor Green
            
            # Save modified content
            $content | Out-File -FilePath $phpIniPath -Encoding ASCII -NoNewline
            Write-Host "  ✓ php.ini updated" -ForegroundColor Green
            Write-Host ""
            Write-Host "✓ Configuration complete!" -ForegroundColor Green
            Write-Host ""
            Write-Host "Next steps:" -ForegroundColor White
            Write-Host "  1. Restart Apache in XAMPP Control Panel" -ForegroundColor Cyan
            Write-Host "  2. Run: .\check-setup.ps1 to verify" -ForegroundColor Cyan
        } else {
            Write-Host "  ⚠ Extensions already enabled in config" -ForegroundColor Yellow
        }
        
    } catch {
        Write-Host "  ✗ Automatic configuration failed: $($_.Exception.Message)" -ForegroundColor Red
        $isAdmin = $false  # Fall through to manual instructions
    }
}

if (-not $isAdmin) {
    Write-Host ""
    Write-Host "==========================================" -ForegroundColor Yellow
    Write-Host "  MANUAL CONFIGURATION REQUIRED" -ForegroundColor Yellow
    Write-Host "==========================================" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Please follow these steps:" -ForegroundColor White
    Write-Host ""
    Write-Host "1. Open this file in Notepad (as Administrator):" -ForegroundColor White
    Write-Host "   $phpIniPath" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "2. Press Ctrl+F to search for:" -ForegroundColor White
    Write-Host "   ;extension=pdo_pgsql" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "3. Remove the semicolon (;) so it looks like:" -ForegroundColor White
    Write-Host "   extension=pdo_pgsql" -ForegroundColor Green
    Write-Host ""
    Write-Host "4. Search for:" -ForegroundColor White
    Write-Host "   ;extension=pgsql" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "5. Remove the semicolon (;) so it looks like:" -ForegroundColor White
    Write-Host "   extension=pgsql" -ForegroundColor Green
    Write-Host ""
    Write-Host "6. If those lines don't exist, add them in the 'Dynamic Extensions' section:" -ForegroundColor White
    Write-Host "   extension=pdo_pgsql" -ForegroundColor Green
    Write-Host "   extension=pgsql" -ForegroundColor Green
    Write-Host ""
    Write-Host "7. Save the file (Ctrl+S)" -ForegroundColor White
    Write-Host ""
    Write-Host "8. Restart Apache in XAMPP Control Panel" -ForegroundColor White
    Write-Host ""
    Write-Host "9. Run: .\check-setup.ps1 to verify" -ForegroundColor White
    Write-Host ""
    Write-Host "==========================================" -ForegroundColor Yellow
    Write-Host ""
    
    # Offer to open the file
    $openFile = Read-Host "Would you like to open php.ini now? (Y/N)"
    if ($openFile -eq "Y" -or $openFile -eq "y") {
        Start-Process notepad.exe -ArgumentList $phpIniPath
    }
}

Write-Host ""
pause
