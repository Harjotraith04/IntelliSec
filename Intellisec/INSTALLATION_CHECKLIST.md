# Installation Checklist - You Have All Downloads!

Great! You've downloaded everything. Now let's install them:

## 📦 Installation Order

### 1️⃣ Install XAMPP First (Recommended)
- Run: `xampp-windows-x64-8.2.12-0-VS16-installer.exe`
- Install to: `C:\xampp` (default)
- Components needed: Apache, PHP, MySQL/MariaDB (default selection is fine)
- Click through the wizard
- **After install**: Enable PHP extensions (see below)

### 2️⃣ Install PostgreSQL
- Run: `postgresql-16.0-2-windows-x64-binaries.zip`
- Extract to: `C:\PostgreSQL\16`
- OR use the installer version if you have it
- **IMPORTANT**: Remember the password you set for the `postgres` user!
- Port: 5432 (default)

### 3️⃣ Install Composer
- Run: `Composer-Setup.exe`
- Point it to PHP location:
  - If using XAMPP: `C:\xampp\php\php.exe`
  - If using standalone PHP: `C:\php\php.exe`
- Let it add to PATH

---

## 🔧 Configure PHP Extensions (CRITICAL)

After installing XAMPP:

1. Open file: `C:\xampp\php\php.ini` (Right-click → Open with Notepad)

2. Find these lines (use Ctrl+F to search):
   ```ini
   ;extension=curl
   ;extension=mbstring
   ;extension=pdo_pgsql
   ;extension=pgsql
   ```

3. Remove the semicolon (`;`) from the start of each line:
   ```ini
   extension=curl
   extension=mbstring
   extension=pdo_pgsql
   extension=pgsql
   ```

4. If `pdo_pgsql` or `pgsql` don't exist, add them at the end of the extensions section

5. Save and close

---

## 🔗 Add to PATH (Windows Environment Variables)

After installing, add these to your PATH:

1. Press `Win + R` → type `sysdm.cpl` → Enter
2. Advanced tab → Environment Variables
3. Under "System variables", find "Path" → Edit
4. Add these (click "New" for each):
   - `C:\xampp\php`
   - `C:\PostgreSQL\16\bin` (or wherever you installed PostgreSQL)
5. Click OK on everything
6. **RESTART PowerShell** (important!)

---

## ✅ Verify Installation

After installing everything and restarting PowerShell, run:

```powershell
# Navigate to project
Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"

# Check if everything is installed
.\check-setup.ps1
```

This will tell you if anything is missing.

---

## 🎯 Quick Setup After Installation

Once check-setup.ps1 passes, follow these commands:

```powershell
# 1. Create database (will prompt for postgres password)
psql -U postgres -c "CREATE USER tirreno_user WITH PASSWORD 'YourSecurePass123!';"
psql -U postgres -c "CREATE DATABASE tirreno OWNER tirreno_user;"
psql -U postgres -c "GRANT ALL PRIVILEGES ON DATABASE tirreno TO tirreno_user;"

# 2. Load database schema
psql -U tirreno_user -d tirreno -h localhost -f .\install\install.sql

# 3. Start the server
.\start-server.ps1

# 4. Open browser to: http://127.0.0.1:8000/install/
```

---

## 🆘 Common Issues

### If PostgreSQL commands don't work:
The binaries ZIP needs to be set up differently. Consider downloading the PostgreSQL **installer** instead (from postgresql.org) which sets up everything automatically.

### If PHP commands don't work:
- Make sure you added `C:\xampp\php` to PATH
- Restart PowerShell after changing PATH
- Run: `php --version` to verify

---

## 📖 Full Guides Available

- **Quick Guide**: See `QUICKSTART.md`
- **Detailed Guide**: See `SETUP_WINDOWS.md`
- **Main README**: See `INSTALL_README.md`

---

## Current Status:
- ✅ All software downloaded
- ⏳ Need to install software
- ⏳ Need to configure PHP extensions
- ⏳ Need to add to PATH
- ⏳ Need to create database
- ⏳ Need to run web installer

**Estimated time to complete**: 15-30 minutes

---

Ready? Start with Step 1 above! 🚀
