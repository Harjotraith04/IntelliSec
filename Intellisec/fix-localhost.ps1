# Fix localhost DNS issue
# Run this as Administrator

Write-Host "Fixing localhost DNS resolution..." -ForegroundColor Yellow

$hostsFile = "C:\Windows\System32\drivers\etc\hosts"

# Check if entry already exists
$content = Get-Content $hostsFile -Raw
if ($content -match "127\.0\.0\.1\s+localhost") {
    Write-Host "localhost entry already exists in hosts file" -ForegroundColor Green
} else {
    Write-Host "Adding localhost entry to hosts file..." -ForegroundColor Yellow
    Add-Content -Path $hostsFile -Value "`n127.0.0.1 localhost"
    Write-Host "Done! localhost should now resolve to 127.0.0.1" -ForegroundColor Green
}

Write-Host ""
Write-Host "Press any key to continue..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
