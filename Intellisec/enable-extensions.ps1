# Simple PHP Extension Enabler
# Run this as Administrator

$phpIni = "C:\xampp\php\php.ini"

Write-Host "Enabling PostgreSQL extensions in PHP..." -ForegroundColor Yellow
Write-Host ""

# Read the file
$content = Get-Content $phpIni -Raw

# Replace the commented lines
$content = $content -replace ";extension=pdo_pgsql", "extension=pdo_pgsql"
$content = $content -replace ";extension=pgsql", "extension=pgsql"

# Write back
$content | Set-Content $phpIni -NoNewline

Write-Host "Done! Extensions enabled." -ForegroundColor Green
Write-Host ""
Write-Host "Now you MUST restart Apache:" -ForegroundColor Yellow
Write-Host "1. Open XAMPP Control Panel" -ForegroundColor Cyan
Write-Host "2. Click Stop next to Apache" -ForegroundColor Cyan
Write-Host "3. Click Start next to Apache" -ForegroundColor Cyan
Write-Host ""
Write-Host "After restarting Apache, verify with:" -ForegroundColor Yellow
Write-Host "  C:\xampp\php\php.exe -m | Select-String pdo_pgsql" -ForegroundColor Cyan
Write-Host ""
