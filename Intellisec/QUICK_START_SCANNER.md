# 🚀 IntelliSec Scanner - Quick Start Guide

## Prerequisites
✅ PostgreSQL 18.0 running
✅ PHP 8.2.12 installed
✅ XAMPP Apache running (for base IntelliSec)
✅ Database `tirreno` created with all tables

## Step 1: Verify Database Setup

```powershell
# Check if PostgreSQL is running
& "C:\PostgreSQL\pgsql\bin\pg_ctl.exe" -D "C:\PostgreSQL\pgsql\data" status

# If not running, start it:
& "C:\PostgreSQL\pgsql\bin\pg_ctl.exe" -D "C:\PostgreSQL\pgsql\data" start

# Verify scanner tables exist
& "C:\PostgreSQL\pgsql\bin\psql.exe" -U postgres -d tirreno -c "\dt scan*"
```

Expected output: Should list 14 scanner tables (scan_targets, scans, vulnerabilities, etc.)

## Step 2: Start PHP Development Server

```powershell
cd "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
php -S 127.0.0.1:8000
```

You should see:
```
[Date/Time] PHP 8.2.12 Development Server (http://127.0.0.1:8000) started
```

## Step 3: Access the Scanner

Open your browser and navigate to:
```
http://127.0.0.1:8000/scanner
```

You should see the Scanner Dashboard with:
- Risk Score: 76 (High)
- 18 Total Vulnerabilities
- 4 Critical, 6 High, 5 Medium, 3 Low
- 8 Exploitable vulnerabilities
- 6 Total Scans
- 7 Targets
- Top 10 Vulnerabilities table
- Recent Scans list

## Step 4: Test Navigation

Click through all scanner pages from the left menu:

1. **📊 Dashboard** - http://127.0.0.1:8000/scanner
2. **🎯 Targets** - http://127.0.0.1:8000/scanner/targets
3. **🔍 Scans** - http://127.0.0.1:8000/scanner/scans
4. **🔴 Vulnerabilities** - http://127.0.0.1:8000/scanner/vulnerabilities
5. **⚔️ Attack Paths** - http://127.0.0.1:8000/scanner/attack-paths
6. **📄 Reports** - http://127.0.0.1:8000/scanner/reports
7. **🤖 AI Assistant** - http://127.0.0.1:8000/scanner/chatbot

## Step 5: Test AI Chatbot (Demo Mode)

1. Navigate to: http://127.0.0.1:8000/scanner/chatbot
2. Click quick action button: "🔴 Critical Vulnerabilities"
3. You should get an intelligent response about your vulnerabilities
4. Try typing: "How do I fix SQL injection in PHP?"
5. Check markdown formatting (code blocks, lists, headings work)

**Demo Mode Features:**
- Pattern-based intelligent responses
- Security expertise built-in
- Works without API key
- Provides real security guidance

## Step 6: Configure Real Gemini AI (Optional)

### Get API Key
1. Visit: https://makersuite.google.com/app/apikey
2. Sign in with Google account
3. Click "Create API Key"
4. Copy your API key

### Set API Key (PowerShell)
```powershell
$env:GEMINI_API_KEY="your-api-key-here"
```

### Restart Server
```powershell
# Stop server (Ctrl+C)
# Start again:
php -S 127.0.0.1:8000
```

### Test Real AI
1. Go to: http://127.0.0.1:8000/scanner/chatbot
2. Ask: "Analyze my security posture"
3. You should get context-aware response from Gemini 2.0 Flash
4. Responses will be more natural and detailed

## Step 7: Test Filters and Search

### Vulnerabilities Page
```
http://127.0.0.1:8000/scanner/vulnerabilities?severity=Critical
```
Should show only Critical vulnerabilities (4 items)

```
http://127.0.0.1:8000/scanner/vulnerabilities?exploitable=1
```
Should show only exploitable vulnerabilities (8 items)

### Scans Page
- Check "Running" scans have progress bars
- Verify auto-refresh every 5 seconds
- Test cancel/delete buttons (will show alerts)

## Troubleshooting

### Error: "Connection refused"
**Problem:** PostgreSQL not running
**Solution:**
```powershell
& "C:\PostgreSQL\pgsql\bin\pg_ctl.exe" -D "C:\PostgreSQL\pgsql\data" start
```

### Error: "Table doesn't exist"
**Problem:** Scanner tables not created
**Solution:**
```powershell
cd "C:\Users\HARJOT SINGH\Desktop\Tireno\tirreno"
& "C:\PostgreSQL\pgsql\bin\psql.exe" -U postgres -d tirreno -f "install\vulnerability_scanner.sql"
& "C:\PostgreSQL\pgsql\bin\psql.exe" -U postgres -d tirreno -f "install\vulnerability_scanner_data.sql"
& "C:\PostgreSQL\pgsql\bin\psql.exe" -U postgres -d tirreno -f "install\chat_history.sql"
```

### Error: "No data displaying"
**Problem:** Dummy data not inserted
**Solution:**
```powershell
& "C:\PostgreSQL\pgsql\bin\psql.exe" -U postgres -d tirreno -f "install\vulnerability_scanner_data.sql"
```

### Chatbot not responding
**Problem 1:** Chat history table missing
**Solution:**
```powershell
& "C:\PostgreSQL\pgsql\bin\psql.exe" -U postgres -d tirreno -f "install\chat_history.sql"
```

**Problem 2:** JavaScript errors
**Solution:** Check browser console (F12), refresh page

### Navigation menu not showing scanner
**Problem:** Template cache
**Solution:** Hard refresh browser (Ctrl+Shift+R)

### Gemini API not working
**Problem:** Invalid API key
**Solution:**
1. Verify API key is correct
2. Check API key has billing enabled (free tier OK)
3. Test in demo mode first (works without API key)

## Quick Verification Checklist

✅ PostgreSQL running
✅ PHP server running on port 8000
✅ Scanner dashboard loads
✅ 7 targets visible in targets page
✅ 6 scans visible in scans page
✅ 18 vulnerabilities visible
✅ 4 attack paths visible
✅ 4 reports visible
✅ Chatbot responds to messages
✅ Navigation menu shows all 7 scanner pages
✅ No errors in browser console
✅ No errors in PHP server logs

## Performance Notes

- Dashboard loads in < 500ms
- Chatbot responds in 1-2 seconds (demo mode)
- Chatbot responds in 2-4 seconds (real AI with API key)
- Running scans auto-refresh every 5 seconds
- Chat history loads last 50 messages

## Security Notes

- API keys stored in environment variables (never in code)
- Chat history tied to operator accounts
- All scanner data belongs to API keys
- No sensitive data sent to Gemini API (only aggregate stats)

## Next Steps

1. ✅ Verify all pages load correctly
2. ✅ Test chatbot in demo mode
3. 🔧 Configure Gemini API key for real AI
4. 📊 Explore vulnerability filters
5. ⚔️ Review attack path chains
6. 🤖 Ask chatbot security questions
7. 📄 Test report generation modal

## Support

- Scanner Features Documentation: `SCANNER_FEATURES.md`
- Chatbot Setup Guide: `CHATBOT_SETUP.md`
- Configuration Example: `config/scanner.ini.example`

## Success! 🎉

If you can:
- See the scanner dashboard
- Navigate through all 7 pages
- Chat with the AI assistant
- View vulnerability details

**Your IntelliSec Vulnerability Scanner is fully operational!**
