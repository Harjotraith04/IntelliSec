# 📁 Setup Files Guide

This folder contains several helper files to make installation easy. Here's what each one does:

---

## 🎯 **START HERE** 

### **Option 1: Complete Wizard (Easiest)**
```powershell
.\complete-setup.ps1
```
This master script guides you through everything step-by-step. **Recommended for first-time setup!**

### **Option 2: Quick Reference**
Read **`SETUP_NOW.md`** - Has the fastest 3-step process with copy-paste commands.

---

## 📖 Documentation Files

| File | Description | When to Read |
|------|-------------|--------------|
| **`SETUP_NOW.md`** | ⚡ Quick setup (3 steps) | You want to get running FAST |
| **`QUICKSTART.md`** | 🏃 Fast setup with detailed commands | You want step-by-step but quick |
| **`SETUP_WINDOWS.md`** | 📚 Complete detailed guide | You want full explanations + troubleshooting |
| **`INSTALL_README.md`** | 📋 Overview + links to other guides | You want to understand what's available |
| **`INSTALLATION_CHECKLIST.md`** | ✅ What to install and how | You just downloaded the software |

---

## 🛠️ Setup Scripts (PowerShell)

### Main Scripts

| Script | Purpose | When to Run |
|--------|---------|-------------|
| **`complete-setup.ps1`** | 🎯 All-in-one setup wizard | **Run this first!** |
| **`enable-php-extensions.ps1`** | Enable PostgreSQL in PHP | If PHP extensions are missing |
| **`setup-postgresql.ps1`** | Initialize & start PostgreSQL | If PostgreSQL isn't running |
| **`setup-database.ps1`** | Create DB, user, load schema | To set up the Tirreno database |

### Helper Scripts

| Script | Purpose | When to Run |
|--------|---------|-------------|
| **`start-server.ps1`** | Start development server | Every time you want to run the app |
| **`check-setup.ps1`** | Verify installation | To check if everything is working |
| **`run-cron.ps1`** | Run background tasks | Schedule with Task Scheduler |

---

## 🔧 Configuration Files

| File | Description |
|------|-------------|
| **`config/config.local.ini.sample`** | Sample config file (don't edit this) |
| **`config/local/config.local.ini`** | Your actual config (created by setup scripts) |
| **`router.php`** | Dev server router (don't modify) |

---

## 📊 Setup Flow Diagram

```
1. Read SETUP_NOW.md or run complete-setup.ps1
   ↓
2. Enable PHP extensions (enable-php-extensions.ps1)
   ↓
3. Setup PostgreSQL (setup-postgresql.ps1)
   ↓
4. Create database (setup-database.ps1)
   ↓
5. Start server (start-server.ps1)
   ↓
6. Open browser → http://127.0.0.1:8000/signup/
   ↓
7. Create admin account
   ↓
8. Done! 🎉
```

---

## 🚀 Your Current Status

Based on what you have installed:
- ✅ XAMPP (PHP 8.2.12)
- ✅ PostgreSQL 18.0  
- ✅ Composer

### What You Need to Do:

1. **Enable PHP PostgreSQL extensions**
   ```powershell
   .\enable-php-extensions.ps1
   ```
   Then restart Apache in XAMPP Control Panel

2. **Setup PostgreSQL**
   ```powershell
   .\setup-postgresql.ps1
   ```

3. **Create the database**
   ```powershell
   .\setup-database.ps1
   ```
   (You'll set a password here)

4. **Start the server**
   ```powershell
   .\start-server.ps1
   ```

5. **Open browser**
   Go to: http://127.0.0.1:8000/signup/

**OR just run:** `.\complete-setup.ps1` and it will guide you!

---

## 🆘 Quick Help

### Issue: "Script cannot be loaded"
```powershell
Set-ExecutionPolicy -Scope CurrentUser -ExecutionPolicy RemoteSigned
```

### Issue: PHP extensions not loading
1. Edit: `C:\xampp\php\php.ini`
2. Uncomment: `extension=pdo_pgsql` and `extension=pgsql`
3. Restart Apache

### Issue: PostgreSQL not found
```powershell
$env:Path += ";C:\PostgreSQL\pgsql\bin"
```

### Issue: Need admin rights
Right-click PowerShell → "Run as Administrator"

---

## 📞 Need More Help?

- **Detailed troubleshooting**: See `SETUP_WINDOWS.md`
- **Quick commands**: See `SETUP_NOW.md`
- **Documentation**: https://docs.tirreno.com/
- **Community**: https://chat.tirreno.com

---

## ✨ Pro Tips

💡 **Run `.\check-setup.ps1` anytime** to see what's missing

💡 **Use `complete-setup.ps1`** for guided setup - it checks each step

💡 **Keep PowerShell open** during setup - you'll need it

💡 **Write down your database password** when you create it!

💡 **Bookmark http://127.0.0.1:8000/** after starting the server

---

**Ready to start?** Run: `.\complete-setup.ps1` 🚀
