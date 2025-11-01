# 🚀 Installation Instructions - READ THIS FIRST

Welcome! This guide will help you install and run **Tirreno** security analytics platform on your Windows machine.

---

## 📋 Choose Your Path

### 🏃‍♂️ **Quick Start** (Recommended)
**Time**: 15-30 minutes  
**For**: Users who want to get running fast with step-by-step commands

👉 **Start here**: Open [`QUICKSTART.md`](./QUICKSTART.md)

---

### 📚 **Detailed Setup Guide**
**Time**: 30-60 minutes  
**For**: Complete walkthrough with troubleshooting and production tips

👉 **Start here**: Open [`SETUP_WINDOWS.md`](./SETUP_WINDOWS.md)

---

## 🎯 What You Need to Install

Before running Tirreno, you need:

| Software | Version | Purpose | Download |
|----------|---------|---------|----------|
| **PHP** | 8.0 - 8.3 | Application runtime | [XAMPP](https://www.apachefriends.org/) (easiest) |
| **PostgreSQL** | 12+ | Database | [PostgreSQL Downloads](https://www.postgresql.org/download/windows/) |
| **Composer** | Latest | PHP dependencies (optional) | [Get Composer](https://getcomposer.org/download/) |

---

## 🛠️ Helper Scripts Included

We've created PowerShell scripts to make your life easier:

### 1. **Check Requirements** ✅
```powershell
.\check-setup.ps1
```
Verifies that PHP, PostgreSQL, and all required extensions are installed.

### 2. **Start Development Server** 🖥️
```powershell
.\start-server.ps1
```
Starts the PHP built-in web server at http://127.0.0.1:8000/

### 3. **Run Background Tasks** ⏰
```powershell
.\run-cron.ps1
```
Executes cron jobs (schedule this with Task Scheduler to run every 10 minutes)

---

## 🚀 Super Quick Start (5 Steps)

If you already have PHP and PostgreSQL installed:

### 1️⃣ Verify Setup
```powershell
.\check-setup.ps1
```

### 2️⃣ Create Database
```powershell
psql -U postgres -c "CREATE USER tirreno_user WITH PASSWORD 'YourPassword123!';"
psql -U postgres -c "CREATE DATABASE tirreno OWNER tirreno_user;"
psql -U tirreno_user -d tirreno -h localhost -f .\install\install.sql
```

### 3️⃣ Start Server
```powershell
.\start-server.ps1
```

### 4️⃣ Open Browser
Go to: http://127.0.0.1:8000/install/

### 5️⃣ Follow Web Installer
Fill in database details and complete setup!

---

## 📖 Documentation Structure

```
📁 tirreno/
├── 📄 INSTALL_README.md      ← You are here! Start point
├── 📄 QUICKSTART.md           ← Fast setup with commands
├── 📄 SETUP_WINDOWS.md        ← Detailed installation guide
├── 📄 README.md               ← Project information
│
├── 🔧 router.php              ← Development server router
├── 🔧 start-server.ps1        ← Start dev server script
├── 🔧 check-setup.ps1         ← Requirements checker
├── 🔧 run-cron.ps1            ← Cron job runner
│
└── 📁 config/
    └── config.local.ini.sample ← Sample configuration
```

---

## ⚡ First Time Installation Flow

```
1. Install Software (PHP, PostgreSQL, Composer)
   ↓
2. Run check-setup.ps1 (verify installation)
   ↓
3. Create PostgreSQL database and user
   ↓
4. Load database schema (install.sql)
   ↓
5. Start development server
   ↓
6. Run web installer at /install/
   ↓
7. Delete install/ folder
   ↓
8. Create admin account at /signup/
   ↓
9. Login and start using Tirreno! 🎉
```

---

## 🆘 Troubleshooting

### "PHP not recognized"
➡️ **Solution**: Install XAMPP or add PHP to your PATH  
📖 **Details**: See `SETUP_WINDOWS.md` → Step 1

### "PostgreSQL not recognized"
➡️ **Solution**: Add PostgreSQL bin folder to PATH  
📖 **Details**: See `SETUP_WINDOWS.md` → Step 2

### "Extension pdo_pgsql not found"
➡️ **Solution**: Enable extensions in php.ini  
📖 **Details**: See `SETUP_WINDOWS.md` → Troubleshooting section

### "Database connection failed"
➡️ **Solution**: Check PostgreSQL service is running  
📖 **Details**: See `SETUP_WINDOWS.md` → Troubleshooting section

---

## 💡 Pro Tips

✨ **Use the check-setup.ps1 script first** - It will tell you exactly what's missing

✨ **Keep PowerShell open** - You'll need it for commands

✨ **Copy-paste commands** - Select text in PowerShell with mouse, right-click to paste

✨ **Remember your passwords** - Write down your PostgreSQL password!

✨ **Bookmark the local URL** - http://127.0.0.1:8000/

---

## 📚 Additional Resources

- **Official Docs**: https://docs.tirreno.com/
- **Live Demo**: https://play.tirreno.com (credentials: admin/tirreno)
- **Community Chat**: https://chat.tirreno.com
- **GitHub Issues**: https://github.com/tirrenotechnologies/tirreno/issues
- **Official Website**: https://www.tirreno.com

---

## 🎓 What is Tirreno?

Tirreno is an **open-source security analytics platform** that helps organizations:

- 👁️ **Monitor user behavior** in real-time
- 🛡️ **Detect threats** with customizable rules
- 📊 **Analyze security events** with detailed dashboards
- 🔍 **Track audit trails** for compliance
- ⚠️ **Alert on suspicious activity** automatically

---

## 🤝 Need Help?

1. **Check the guides first**: `QUICKSTART.md` or `SETUP_WINDOWS.md`
2. **Run diagnostics**: `.\check-setup.ps1`
3. **Read troubleshooting**: In `SETUP_WINDOWS.md`
4. **Ask the community**: https://chat.tirreno.com
5. **Report bugs**: https://github.com/tirrenotechnologies/tirreno/issues

---

## ⚖️ License

This project is licensed under **GNU Affero General Public License v3.0 (AGPL-3.0)**

See `LICENSE` file for details.

---

## 🎉 Ready to Start?

Pick your guide:
- 🏃‍♂️ Quick setup: **[QUICKSTART.md](./QUICKSTART.md)**
- 📚 Detailed guide: **[SETUP_WINDOWS.md](./SETUP_WINDOWS.md)**

---

**Made with ❤️ by Tirreno Technologies**

*For secure, sovereign, and powerful security analytics*
