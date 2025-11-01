@echo off
cd /d "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
echo.
echo ========================================
echo   Starting Tirreno
echo ========================================
echo.
echo Starting PostgreSQL...
C:\PostgreSQL\pgsql\bin\pg_ctl.exe start -D C:\PostgreSQL\pgsql\data >nul 2>&1
timeout /t 2 /nobreak >nul
echo PostgreSQL started
echo.
echo ========================================
echo   Tirreno Development Server
echo ========================================
echo.
echo Server starting at: http://127.0.0.1:8000
echo.
echo Open your browser and go to:
echo   http://127.0.0.1:8000/signup/
echo.
echo Press Ctrl+C to stop the server
echo.
echo ========================================
echo.
C:\xampp\php\php.exe -S 127.0.0.1:8000 router.php
pause
