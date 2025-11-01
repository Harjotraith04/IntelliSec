# Start Everything - PostgreSQL + Web Server

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "  Starting Tirreno" -ForegroundColor Cyan
Write-Host "========================================`n" -ForegroundColor Cyan

# Step 1: Start PostgreSQL
Write-Host "Starting PostgreSQL..." -ForegroundColor Yellow
$pgProcess = Get-Process -Name "postgres" -ErrorAction SilentlyContinue

if ($null -eq $pgProcess) {
    C:\PostgreSQL\pgsql\bin\pg_ctl.exe start -D C:\PostgreSQL\pgsql\data
    Start-Sleep -Seconds 3
    Write-Host "PostgreSQL started`n" -ForegroundColor Green
} else {
    Write-Host "PostgreSQL already running`n" -ForegroundColor Green
}

# Step 2: Navigate to project
Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"

# Step 3: Start web server
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Development Server Starting" -ForegroundColor Cyan
Write-Host "========================================`n" -ForegroundColor Cyan
Write-Host "Open your browser:" -ForegroundColor White
Write-Host "  http://127.0.0.1:8000/`n" -ForegroundColor Green
Write-Host "Create account at:" -ForegroundColor White
Write-Host "  http://127.0.0.1:8000/signup/`n" -ForegroundColor Cyan
Write-Host "Press Ctrl+C to stop`n" -ForegroundColor Yellow
Write-Host "========================================`n" -ForegroundColor Cyan

C:\xampp\php\php.exe -S 127.0.0.1:8000 router.php
