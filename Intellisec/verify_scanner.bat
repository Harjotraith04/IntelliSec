@echo off
echo ========================================
echo IntelliSec Scanner - Complete Verification
echo ========================================
echo.

echo [1/7] Checking PHP...
php -v
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PHP not found! Please install PHP 8.2+
    pause
    exit /b 1
)
echo [OK] PHP is installed
echo.

echo [2/7] Checking PostgreSQL...
psql --version
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PostgreSQL not found! Please ensure it's in PATH
    pause
    exit /b 1
)
echo [OK] PostgreSQL is installed
echo.

echo [3/7] Checking Scanner Files...
if exist "app\Controllers\Admin\Scanner\Dashboard.php" (
    echo [OK] Dashboard Controller exists
) else (
    echo [ERROR] Dashboard Controller missing!
)

if exist "app\Models\Scanner\Vulnerability.php" (
    echo [OK] Vulnerability Model exists
) else (
    echo [ERROR] Vulnerability Model missing!
)

if exist "ui\templates\scanner\dashboard.html" (
    echo [OK] Dashboard Template exists
) else (
    echo [ERROR] Dashboard Template missing!
)

if exist "app\Services\GeminiAI.php" (
    echo [OK] Gemini AI Service exists
) else (
    echo [ERROR] Gemini AI Service missing!
)
echo.

echo [4/7] Checking Configuration...
if exist "config\routes.ini" (
    findstr /C:"/scanner" config\routes.ini >nul
    if %ERRORLEVEL% EQU 0 (
        echo [OK] Scanner routes configured
    ) else (
        echo [ERROR] Scanner routes not found in routes.ini!
    )
) else (
    echo [ERROR] routes.ini not found!
)
echo.

echo [5/7] Checking Navigation Menu...
if exist "ui\templates\parts\leftMenu.html" (
    findstr /C:"Vulnerability Scanner" ui\templates\parts\leftMenu.html >nul
    if %ERRORLEVEL% EQU 0 (
        echo [OK] Scanner menu item found
    ) else (
        echo [ERROR] Scanner menu item not in leftMenu.html!
    )
) else (
    echo [ERROR] leftMenu.html not found!
)
echo.

echo [6/7] Testing Database Connection...
psql -U tirreno_user -d tirreno -c "SELECT COUNT(*) as targets FROM scan_targets; SELECT COUNT(*) as vulns FROM vulnerabilities;" 2>nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Database connection successful
) else (
    echo [WARNING] Could not connect to database. Run install scripts first!
    echo Run these commands in psql:
    echo   \i install/vulnerability_scanner.sql
    echo   \i install/vulnerability_scanner_data.sql
)
echo.

echo [7/7] Checking PHP Server Status...
netstat -ano | findstr :8000 >nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Server is running on port 8000
) else (
    echo [WARNING] Server not running on port 8000
    echo To start server, run: php -S 127.0.0.1:8000
)
echo.

echo ========================================
echo Verification Complete!
echo ========================================
echo.
echo Next Steps:
echo 1. If server is not running: php -S 127.0.0.1:8000
echo 2. Login at: http://127.0.0.1:8000
echo 3. Access scanner: http://127.0.0.1:8000/scanner
echo 4. Clear browser cache if scanner not visible
echo.
echo For detailed troubleshooting, see: COMPLETE_SETUP_GUIDE.md
echo.
pause
