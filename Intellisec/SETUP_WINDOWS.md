# Complete Setup Guide for Tirreno on Windows

This guide will walk you through installing all required software and running the Tirreno security analytics platform on Windows.

## Table of Contents
1. [System Requirements](#system-requirements)
2. [Software Installation](#software-installation)
3. [Project Setup](#project-setup)
4. [Database Configuration](#database-configuration)
5. [Running the Application](#running-the-application)
6. [Post-Installation Steps](#post-installation-steps)
7. [Troubleshooting](#troubleshooting)

---

## System Requirements

### Minimum Requirements
- **Operating System**: Windows 10 or later
- **RAM**: 640 MB (4 GB recommended)
- **Storage**: 3 GB for PostgreSQL + application files
- **Internet**: Required for downloading software and optional API enrichment

### Software Requirements
- PHP 8.0 to 8.3
- PostgreSQL 12 or greater
- Composer (PHP dependency manager)
- Web browser (Chrome, Firefox, or Edge)

---

## Software Installation

### Step 1: Install PHP

#### Option A: Using XAMPP (Recommended for Beginners - Includes Apache)

1. **Download XAMPP**
   - Visit: https://www.apachefriends.org/download.html
   - Download XAMPP for Windows (PHP 8.2 or 8.3 version)
   - File size: ~150 MB

2. **Install XAMPP**
   - Run the installer as Administrator
   - Install to: `C:\xampp` (default location)
   - Select components: Apache, PHP, MySQL/MariaDB (you won't use MySQL, but it's fine)
   - Click "Next" through the wizard

3. **Enable Required PHP Extensions**
   - Open: `C:\xampp\php\php.ini` in Notepad
   - Find and **uncomment** (remove the `;` at the start) these lines:
     ```ini
     extension=curl
     extension=mbstring
     extension=pdo_pgsql
     extension=pgsql
     ```
   - If `pdo_pgsql` or `pgsql` lines don't exist, add them:
     ```ini
     extension=pdo_pgsql
     extension=pgsql
     ```
   - Save and close the file

4. **Add PHP to PATH**
   - Press `Win + R`, type `sysdm.cpl`, press Enter
   - Go to "Advanced" tab → "Environment Variables"
   - Under "System variables", find "Path", click "Edit"
   - Click "New" and add: `C:\xampp\php`
   - Click OK on all dialogs
   - **Restart PowerShell** for changes to take effect

5. **Verify PHP Installation**
   - Open a **new** PowerShell window
   - Run:
     ```powershell
     php --version
     ```
   - You should see: `PHP 8.x.x` (8.0 or higher)

#### Option B: Standalone PHP (Advanced Users)

1. Download PHP from: https://windows.php.net/download/
2. Extract to `C:\php`
3. Copy `php.ini-development` to `php.ini`
4. Enable extensions as shown above
5. Add `C:\php` to PATH

---

### Step 2: Install PostgreSQL

1. **Download PostgreSQL**
   - Visit: https://www.postgresql.org/download/windows/
   - Click "Download the installer"
   - Download PostgreSQL 16 (or latest stable version)
   - File size: ~250 MB

2. **Install PostgreSQL**
   - Run the installer as Administrator
   - Install location: `C:\Program Files\PostgreSQL\16` (default)
   - Set a **password for postgres user** (remember this!)
     - Example: `postgres123` (use a strong password in production)
   - Port: `5432` (default)
   - Locale: Default
   - Click through the wizard to complete installation

3. **Add PostgreSQL to PATH**
   - Press `Win + R`, type `sysdm.cpl`, press Enter
   - Go to "Advanced" tab → "Environment Variables"
   - Under "System variables", find "Path", click "Edit"
   - Click "New" and add: `C:\Program Files\PostgreSQL\16\bin`
   - Click OK on all dialogs
   - **Restart PowerShell**

4. **Verify PostgreSQL Installation**
   - Open a **new** PowerShell window
   - Run:
     ```powershell
     psql --version
     ```
   - You should see: `psql (PostgreSQL) 16.x`

---

### Step 3: Install Composer

1. **Download Composer**
   - Visit: https://getcomposer.org/download/
   - Click "Composer-Setup.exe" (Windows Installer)
   - File size: ~2 MB

2. **Install Composer**
   - Run the installer
   - When asked for PHP location, browse to:
     - If XAMPP: `C:\xampp\php\php.exe`
     - If standalone: `C:\php\php.exe`
   - Enable "Add to PATH" (should be checked by default)
   - Complete the installation
   - **Restart PowerShell**

3. **Verify Composer Installation**
   - Open a **new** PowerShell window
   - Run:
     ```powershell
     composer --version
     ```
   - You should see: `Composer version 2.x.x`

---

## Project Setup

### Step 1: Verify Project Location

Your project is at: `C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno`

Open PowerShell and navigate to the project:
```powershell
Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
```

### Step 2: Install PHP Dependencies (Optional but Recommended)

The project includes fallback libraries in the `libs/` folder, but using Composer is recommended:

```powershell
composer install
```

**Note**: If you skip this step, the application will use the bundled libraries in `libs/` folder.

---

## Database Configuration

### Step 1: Create PostgreSQL Database and User

Open PowerShell as Administrator and run these commands one by one:

```powershell
# Connect to PostgreSQL as superuser
# Enter the password you set during PostgreSQL installation when prompted
psql -U postgres

# Once connected to psql, run these SQL commands:
```

In the `psql` prompt (you'll see `postgres=#`), run:

```sql
-- Create a user for Tirreno
CREATE USER tirreno_user WITH PASSWORD 'SecurePassword123!';

-- Create the database
CREATE DATABASE tirreno OWNER tirreno_user;

-- Grant all privileges
GRANT ALL PRIVILEGES ON DATABASE tirreno TO tirreno_user;

-- Quit psql
\q
```

### Step 2: Load Database Schema

Now apply the database schema from the project:

```powershell
# Navigate to project directory if not already there
Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"

# Import the database schema
psql -U tirreno_user -d tirreno -h localhost -p 5432 -f .\install\install.sql
```

When prompted, enter the password you set for `tirreno_user` (e.g., `SecurePassword123!`).

**Expected Output**: You should see various `CREATE TABLE`, `CREATE INDEX`, etc. messages. No errors means success!

---

## Running the Application

### Method 1: Using PHP Built-in Server (Recommended for Development)

This is the easiest way to get started:

1. **Navigate to Project Directory**
   ```powershell
   Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
   ```

2. **Start the Server**
   ```powershell
   php -S 127.0.0.1:8000 router.php
   ```

   You should see:
   ```
   PHP 8.x.x Development Server (http://127.0.0.1:8000) started
   ```

3. **Access the Web Installer**
   - Open your web browser
   - Go to: http://127.0.0.1:8000/install/
   - Fill in the database connection details:
     - **Username**: `tirreno_user`
     - **Password**: `SecurePassword123!` (or whatever you set)
     - **Host**: `localhost`
     - **Port**: `5432`
     - **Database name**: `tirreno`
     - **Admin email**: (optional) your email
   - Click "Connect"

4. **Complete Installation**
   - The installer will verify requirements and set up configuration
   - If successful, you'll see "Setup completed!"
   - **Important**: Delete the `install/` folder as instructed

5. **Create Your Admin Account**
   - After deleting `install/`, go to: http://127.0.0.1:8000/signup/
   - Create your administrator account
   - Login at: http://127.0.0.1:8000/

**To stop the server**: Press `Ctrl+C` in the PowerShell window

---

### Method 2: Using XAMPP Apache (Alternative)

If you prefer using Apache instead of PHP's built-in server:

1. **Configure Apache Virtual Host**
   - Open XAMPP Control Panel (run as Administrator)
   - Click "Config" next to Apache → "Apache (httpd.conf)"
   - At the end of the file, add:
     ```apache
     <VirtualHost *:80>
         DocumentRoot "C:/Users/HARJOT SINGH/Desktop/Tireno/tirreno"
         ServerName tirreno.local
         <Directory "C:/Users/HARJOT SINGH/Desktop/Tireno/tirreno">
             AllowOverride All
             Require all granted
         </Directory>
     </VirtualHost>
     ```
   - Save and close

2. **Edit Windows Hosts File**
   - Open Notepad as Administrator
   - Open: `C:\Windows\System32\drivers\etc\hosts`
   - Add this line:
     ```
     127.0.0.1    tirreno.local
     ```
   - Save and close

3. **Enable mod_rewrite**
   - In XAMPP Control Panel: Config → Apache (httpd.conf)
   - Find the line: `#LoadModule rewrite_module modules/mod_rewrite.so`
   - Remove the `#` to uncomment it
   - Save and close

4. **Start Apache**
   - In XAMPP Control Panel, click "Start" next to Apache
   - Access application at: http://tirreno.local/install/

---

## Post-Installation Steps

### Step 1: Delete Install Directory

**IMPORTANT**: After successful installation, delete the `install/` folder for security:

```powershell
Remove-Item -Recurse -Force "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno\install"
```

### Step 2: Set Up Cron Jobs (Background Tasks)

Tirreno needs to run background tasks every 10 minutes. On Windows, use Task Scheduler:

1. **Create a PowerShell Script**
   - A script `run-cron.ps1` has been created in your project directory
   - Or create it manually (see helper scripts section)

2. **Set Up Task Scheduler**
   - Press `Win + R`, type `taskschd.msc`, press Enter
   - Click "Create Basic Task"
   - **Name**: Tirreno Cron Job
   - **Trigger**: Daily, starting today
   - **Recur every**: 1 day
   - **Action**: Start a program
   - **Program/script**: `powershell.exe`
   - **Add arguments**: `-ExecutionPolicy Bypass -File "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno\run-cron.ps1"`
   - Finish the wizard

3. **Configure Repeating**
   - Find the task you just created
   - Right-click → Properties
   - Go to "Triggers" tab
   - Double-click the trigger
   - Check "Repeat task every" → Select "10 minutes"
   - Set "for a duration of" → "Indefinitely"
   - Click OK

---

## Troubleshooting

### Common Issues and Solutions

#### Issue: "PHP is not recognized"
**Solution**: 
- Make sure you added PHP to PATH (see Step 1)
- Restart PowerShell after adding to PATH
- Verify with: `php --version`

#### Issue: "Extension pdo_pgsql not found"
**Solution**:
- Edit `php.ini` (XAMPP: `C:\xampp\php\php.ini`)
- Uncomment: `extension=pdo_pgsql` and `extension=pgsql`
- If using XAMPP, restart Apache
- If using built-in server, restart the server

#### Issue: "Could not connect to database"
**Solutions**:
- Verify PostgreSQL is running:
  ```powershell
  Get-Service -Name postgresql*
  ```
- If not running, start it:
  ```powershell
  Start-Service -Name postgresql-x64-16  # Adjust version number
  ```
- Check credentials are correct
- Verify database exists:
  ```powershell
  psql -U postgres -c "\l"
  ```

#### Issue: "Permission denied writing config file"
**Solution**:
- Make sure `config/local/` directory exists:
  ```powershell
  New-Item -ItemType Directory -Force -Path ".\config\local"
  ```
- Run PowerShell as Administrator if needed

#### Issue: "404 errors for all pages"
**Solutions**:
- If using Apache: Make sure `.htaccess` exists and `mod_rewrite` is enabled
- If using PHP built-in server: Make sure you're using `router.php`:
  ```powershell
  php -S 127.0.0.1:8000 router.php
  ```

#### Issue: "Composer install fails"
**Solution**:
- This is optional! The app includes fallback libraries
- If you want to use Composer, try:
  ```powershell
  composer install --ignore-platform-reqs
  ```

### Checking PHP Extensions

To verify which extensions are loaded:

```powershell
php -m
```

Look for: `PDO`, `pdo_pgsql`, `pgsql`, `curl`, `mbstring`

### Database Connection Test

Quick test to verify database connection:

```powershell
psql -U tirreno_user -d tirreno -h localhost -c "SELECT version();"
```

---

## Quick Reference Commands

### Start the Development Server
```powershell
Set-Location "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
php -S 127.0.0.1:8000 router.php
```

### Run Cron Jobs Manually
```powershell
php "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno\index.php" /cron
```

### Access Points
- **Main Application**: http://127.0.0.1:8000/
- **Installer** (first time only): http://127.0.0.1:8000/install/
- **Signup** (after install): http://127.0.0.1:8000/signup/
- **Login**: http://127.0.0.1:8000/login/ (or just homepage)

---

## Next Steps

After successful installation:

1. **Create your admin account** at `/signup/`
2. **Review the documentation** at https://docs.tirreno.com/
3. **Integrate with your application** using the API endpoints
4. **Set up security rules** in the dashboard
5. **Configure email notifications** (optional)

---

## Support and Resources

- **Official Website**: https://www.tirreno.com
- **Documentation**: https://docs.tirreno.com
- **Live Demo**: https://play.tirreno.com (admin/tirreno)
- **Community**: https://chat.tirreno.com
- **GitHub Issues**: https://github.com/tirrenotechnologies/tirreno/issues

---

## Security Notes

### For Production Deployments

If you plan to use this in production:

1. **Use strong passwords** for database and admin accounts
2. **Enable HTTPS** - set `FORCE_HTTPS = true` in config
3. **Set `DEBUG = 0`** in `config/config.ini`
4. **Restrict database access** to localhost only
5. **Keep PHP and PostgreSQL updated**
6. **Set proper file permissions**:
   ```powershell
   # Run these commands in the project directory
   icacls ".\config" /inheritance:r /grant:r "Users:(R,RD)"
   icacls ".\tmp" /grant "Users:(F)"
   icacls ".\assets" /grant "Users:(F)"
   ```

### Default Credentials

The installer will ask you to create an admin account. There are no default credentials.

---

**Congratulations!** You now have Tirreno running on your Windows machine.

For detailed usage instructions, please refer to the [User Guide](https://docs.tirreno.com/).
