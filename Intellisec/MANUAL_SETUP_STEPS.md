# STEP-BY-STEP SETUP - Follow These Instructions Exactly

## STEP 1: Enable PHP PostgreSQL Extensions (5 minutes)

### Manual Method (Easiest):

1. Open File Explorer
2. Navigate to: C:\xampp\php
3. Find the file: php.ini
4. Right-click php.ini -> Open with Notepad
5. Press Ctrl+F to open Find
6. Search for: extension=curl
7. Look for these lines (they might have a semicolon ; at the start):
   ;extension=pdo_pgsql
   ;extension=pgsql

8. Remove the semicolon (;) so they look like:
   extension=pdo_pgsql
   extension=pgsql

9. If those lines don't exist, add them after extension=curl:
   extension=curl
   extension=pdo_pgsql
   extension=pgsql
   extension=mbstring

10. Save the file (Ctrl+S)
11. Close Notepad

12. Open XAMPP Control Panel
13. Stop Apache (click Stop)
14. Start Apache (click Start)

### Verify it worked:
Open PowerShell and run:
```
C:\xampp\php\php.exe -m | Select-String -Pattern "pdo_pgsql"
```

You should see: pdo_pgsql

---

## STEP 2: Add PostgreSQL to PATH (2 minutes)

1. Press Windows key + R
2. Type: sysdm.cpl
3. Press Enter
4. Click "Advanced" tab
5. Click "Environment Variables" button
6. Under "System variables", find "Path"
7. Click "Edit"
8. Click "New"
9. Add: C:\PostgreSQL\pgsql\bin
10. Click OK on all windows
11. Close and reopen PowerShell

### Verify it worked:
```
psql --version
```

You should see: psql (PostgreSQL) 18.0

---

## STEP 3: Initialize PostgreSQL (5 minutes)

### Run these commands in PowerShell:

```powershell
# Navigate to project
cd "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"

# Add PostgreSQL to PATH for this session
$env:Path += ";C:\PostgreSQL\pgsql\bin"

# Create data directory
New-Item -ItemType Directory -Force -Path "C:\PostgreSQL\pgsql\data"

# Initialize PostgreSQL
C:\PostgreSQL\pgsql\bin\initdb.exe -D "C:\PostgreSQL\pgsql\data" -U postgres -E UTF8 -A trust

# Start PostgreSQL
Start-Process -FilePath "C:\PostgreSQL\pgsql\bin\pg_ctl.exe" -ArgumentList "start -D C:\PostgreSQL\pgsql\data" -WindowStyle Hidden

# Wait for it to start
Start-Sleep -Seconds 5

# Verify it's running
Get-Process -Name "postgres"
```

You should see postgres processes running.

---

## STEP 4: Create Tirreno Database (5 minutes)

### Run these commands one by one:

```powershell
# Create database user (choose your own password!)
psql -U postgres -c "CREATE USER tirreno_user WITH PASSWORD 'MySecurePass123';"

# Create database
psql -U postgres -c "CREATE DATABASE tirreno OWNER tirreno_user;"

# Grant privileges
psql -U postgres -c "GRANT ALL PRIVILEGES ON DATABASE tirreno TO tirreno_user;"

# Load database schema
$env:PGPASSWORD = "MySecurePass123"
psql -U tirreno_user -d tirreno -h localhost -f ".\install\install.sql"
$env:PGPASSWORD = $null
```

Replace 'MySecurePass123' with your own password!

---

## STEP 5: Create Configuration File (2 minutes)

```powershell
# Create config directory
New-Item -ItemType Directory -Force -Path ".\config\local"

# Create the configuration file
@"
[globals]
SITE=http://localhost
DATABASE_URL=postgres://tirreno_user:MySecurePass123@localhost:5432/tirreno
PEPPER=$(-join ((48..57) + (65..90) + (97..122) | Get-Random -Count 32 | ForEach-Object {[char]$_}))
DEBUG=1
"@ | Out-File -FilePath ".\config\local\config.local.ini" -Encoding ASCII
```

Remember to use YOUR password in DATABASE_URL!

---

## STEP 6: Start the Development Server (1 minute)

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8000 router.php
```

You should see:
```
PHP 8.2.12 Development Server (http://127.0.0.1:8000) started
```

---

## STEP 7: Open Browser and Create Account

1. Open your web browser
2. Go to: http://127.0.0.1:8000/signup/
3. Fill in the form to create your admin account
4. Login and start using Tirreno!

---

## Troubleshooting:

### If "psql not recognized":
```powershell
$env:Path += ";C:\PostgreSQL\pgsql\bin"
```

### If "php not recognized":
```powershell
$env:Path += ";C:\xampp\php"
```

### If Apache won't start:
- Check if another program is using port 80
- In XAMPP, click "Config" -> change port to 8080

### If database connection fails:
- Make sure PostgreSQL is running: Get-Process -Name "postgres"
- Check your password in config.local.ini matches what you set

---

## Quick Status Check:

```powershell
# Check PHP
C:\xampp\php\php.exe --version

# Check PHP extensions
C:\xampp\php\php.exe -m | Select-String -Pattern "pdo_pgsql"

# Check PostgreSQL
psql --version

# Check if PostgreSQL is running
Get-Process -Name "postgres"
```

All should return results without errors.

---

**Start with STEP 1 and work through each step in order!**
