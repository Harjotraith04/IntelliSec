# 🎯 QUICK SETUP - You Have Everything Installed!

## ✅ What You Have:
- ✅ XAMPP (PHP 8.2.12 + Apache)
- ✅ PostgreSQL 18.0
- ✅ Composer

## ⚡ Quick 3-Step Setup:

### Step 1: Enable PHP Extensions (5 minutes)
```powershell
.\enable-php-extensions.ps1
```
Then restart Apache in XAMPP Control Panel.

**OR manually:**
1. Open `C:\xampp\php\php.ini` in Notepad
2. Find and uncomment (remove `;`):
   - `;extension=pdo_pgsql` → `extension=pdo_pgsql`
   - `;extension=pgsql` → `extension=pgsql`
3. Save file
4. Restart Apache in XAMPP

---

### Step 2: Setup Database (5 minutes)
```powershell
# First, setup PostgreSQL (if not running)
.\setup-postgresql.ps1

# Then create the database
.\setup-database.ps1
```

When prompted, enter a password for the database user (e.g., `tirreno123`)

---

### Step 3: Start Server (1 minute)
```powershell
.\start-server.ps1
```

Open browser: **http://127.0.0.1:8000/signup/**

Create your admin account and you're done! 🎉

---

## 🚀 All-in-One Wizard:
```powershell
.\complete-setup.ps1
```
This runs all steps automatically!

---

## 📋 Script Reference:

| Script | Purpose |
|--------|---------|
| `complete-setup.ps1` | **Run this first!** Does everything |
| `enable-php-extensions.ps1` | Enable PostgreSQL support in PHP |
| `setup-postgresql.ps1` | Initialize and start PostgreSQL |
| `setup-database.ps1` | Create database, user, and schema |
| `start-server.ps1` | Start the development server |
| `check-setup.ps1` | Verify everything is working |
| `run-cron.ps1` | Run background tasks |

---

## 🆘 Troubleshooting:

### Apache won't start in XAMPP?
- Port 80 or 443 might be in use
- Click "Netstat" in XAMPP to check
- Or use different ports in XAMPP config

### PostgreSQL not found?
Add to PATH:
```powershell
$env:Path += ";C:\PostgreSQL\pgsql\bin"
```

### "Extension pdo_pgsql not found"?
1. Run `.\enable-php-extensions.ps1`
2. Restart Apache in XAMPP
3. Run `.\check-setup.ps1` to verify

---

## 🎯 Current Status:

Based on your installation:
- ✅ XAMPP installed (`C:\xampp`)
- ✅ PostgreSQL installed (`C:\PostgreSQL\pgsql`)
- ✅ Composer installed
- ⏳ **TODO**: Enable PHP extensions
- ⏳ **TODO**: Setup database
- ⏳ **TODO**: Start server

---

## 🏃 Fastest Path (Copy-Paste):

```powershell
# 1. Enable extensions and restart Apache manually, then:

# 2. Setup everything
.\complete-setup.ps1

# That's it! Follow the prompts.
```

---

## 📍 Important URLs:

- **Main App**: http://127.0.0.1:8000/
- **Signup**: http://127.0.0.1:8000/signup/
- **Login**: http://127.0.0.1:8000/login/

---

## 🎓 After Setup:

1. ✓ Create admin account at `/signup/`
2. ✓ Explore the dashboard
3. ✓ Set up API keys for your app
4. ✓ Configure security rules
5. ✓ Read docs: https://docs.tirreno.com/

---

**Ready? Run:** `.\complete-setup.ps1`

**Need help?** See `SETUP_WINDOWS.md` for detailed guide.
