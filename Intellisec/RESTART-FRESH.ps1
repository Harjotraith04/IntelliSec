# Stop any running PHP servers
Write-Host "Stopping any running PHP servers..." -ForegroundColor Yellow
Get-Process -Name php -ErrorAction SilentlyContinue | Stop-Process -Force

# Wait a moment
Start-Sleep -Seconds 2

# Start PostgreSQL if not running
Write-Host "Starting PostgreSQL..." -ForegroundColor Green
& "C:\PostgreSQL\pgsql\bin\pg_ctl.exe" -D "C:\PostgreSQL\pgsql\data" start

# Wait for PostgreSQL to start
Start-Sleep -Seconds 3

# Start PHP server
Write-Host "`nStarting PHP Development Server..." -ForegroundColor Green
Write-Host "Access the application at: http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "`nIMPORTANT: Clear your browser cookies for 127.0.0.1 before logging in!" -ForegroundColor Red
Write-Host "In Chrome: Press F12 > Application tab > Cookies > http://127.0.0.1:8000 > Clear all" -ForegroundColor Yellow
Write-Host "`nPress Ctrl+C to stop the server`n" -ForegroundColor Yellow

Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
php -S 127.0.0.1:8000 router.php
