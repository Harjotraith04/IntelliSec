# Quick Start Guide - Tirreno on Windows

This is a condensed guide to get you up and running quickly. For detailed instructions, see `SETUP_WINDOWS.md`.

## Prerequisites

You need to install these (if not already installed):

1. **PHP 8.0+** with extensions: `pdo_pgsql`, `pgsql`, `curl`, `mbstring`
2. **PostgreSQL 12+**
3. **Composer** (optional, but recommended)

### Quick Install Links:
- **XAMPP** (includes PHP + Apache): https://www.apachefriends.org/download.html
- **PostgreSQL**: https://www.postgresql.org/download/windows/
- **Composer**: https://getcomposer.org/download/

## Step-by-Step Setup

### 1. Verify Your Setup

Open PowerShell in this directory and run:

```powershell
.\check-setup.ps1
```

This will check if all requirements are installed. If anything is missing, follow the instructions in `SETUP_WINDOWS.md`.

### 2. Create PostgreSQL Database

Open PowerShell as Administrator:

```powershell
# Connect to PostgreSQL
psql -U postgres

# In psql, run these commands:
CREATE USER tirreno_user WITH PASSWORD 'SecurePassword123!';
CREATE DATABASE tirreno OWNER tirreno_user;
GRANT ALL PRIVILEGES ON DATABASE tirreno TO tirreno_user;
\q

# Load the database schema
Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
psql -U tirreno_user -d tirreno -h localhost -f .\install\install.sql
```

**Note**: Replace `SecurePassword123!` with your own secure password!

### 3. Start the Development Server

```powershell
.\start-server.ps1
```

### 4. Run the Web Installer

1. Open your browser: http://127.0.0.1:8000/install/
2. Fill in the database details:
   - Username: `tirreno_user`
   - Password: `SecurePassword123!` (or your password)
   - Host: `localhost`
   - Port: `5432`
   - Database: `tirreno`
3. Click "Connect" and follow the instructions

### 5. Delete Install Directory

After successful installation:

```powershell
Remove-Item -Recurse -Force .\install
```

### 6. Create Your Admin Account

Go to: http://127.0.0.1:8000/signup/

---

## Alternative: Manual Configuration (Skip Installer)

If you prefer to configure manually:

1. Create directory:
   ```powershell
   New-Item -ItemType Directory -Force -Path .\config\local
   ```

2. Copy sample config:
   ```powershell
   Copy-Item .\config\config.local.ini.sample .\config\local\config.local.ini
   ```

3. Edit `config\local\config.local.ini` and update:
   - `DATABASE_URL` with your database credentials
   - `PEPPER` with a random 32-character string
   - `SITE` with your domain (or keep `http://localhost`)

4. Apply database schema (if not done yet):
   ```powershell
   psql -U tirreno_user -d tirreno -h localhost -f .\install\install.sql
   ```

5. Start server and go to signup: http://127.0.0.1:8000/signup/

---

## Common Commands

### Start the server
```powershell
.\start-server.ps1
```

### Check setup
```powershell
.\check-setup.ps1
```

### Run cron jobs manually
```powershell
.\run-cron.ps1
```

### Install PHP dependencies (optional)
```powershell
composer install
```

---

## Troubleshooting

### "PHP not recognized"
- Install PHP or XAMPP
- Add PHP to PATH: `C:\xampp\php`
- Restart PowerShell

### "PostgreSQL not recognized"
- Install PostgreSQL
- Add to PATH: `C:\Program Files\PostgreSQL\16\bin`
- Restart PowerShell

### "Extension pdo_pgsql not found"
- Edit `php.ini` (e.g., `C:\xampp\php\php.ini`)
- Uncomment: `extension=pdo_pgsql` and `extension=pgsql`
- Restart Apache or web server

### "Database connection failed"
- Check PostgreSQL service is running:
  ```powershell
  Get-Service -Name postgresql*
  ```
- Start if stopped:
  ```powershell
  Start-Service -Name postgresql-x64-16
  ```

### "Permission denied"
- Run PowerShell as Administrator
- Check `config` folder is writable

---

## What's Next?

After installation:
1. ✓ Create admin account at `/signup/`
2. ✓ Login and explore the dashboard
3. ✓ Read the docs: https://docs.tirreno.com/
4. ✓ Set up API keys for your application
5. ✓ Configure security rules
6. ✓ Set up cron jobs (Task Scheduler)

---

## Files Created for You

- `router.php` - Routes requests for PHP built-in server
- `start-server.ps1` - Easy way to start the development server
- `check-setup.ps1` - Verifies all requirements are met
- `run-cron.ps1` - Runs background tasks (schedule with Task Scheduler)
- `config\config.local.ini.sample` - Sample configuration file

---

## Need Help?

- **Detailed Guide**: See `SETUP_WINDOWS.md`
- **Documentation**: https://docs.tirreno.com/
- **Live Demo**: https://play.tirreno.com (admin/tirreno)
- **Community**: https://chat.tirreno.com
- **Issues**: https://github.com/tirrenotechnologies/tirreno/issues

---

**Pro Tip**: Bookmark http://127.0.0.1:8000/ for easy access!
