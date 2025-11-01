# IntelliSec AI Chatbot Configuration

## Google Gemini 2.0 Flash API Setup

The AI chatbot uses Google's **Gemini 2.0 Flash (Experimental)** model for real AI-powered security assistance - the latest and fastest model with enhanced capabilities.

### Getting Your API Key

1. Visit [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Sign in with your Google account
3. Click "Create API Key"
4. Copy your API key

### Configuration

Add your API key to the environment configuration:

**Option 1: Environment Variable (Recommended)**
```bash
# Windows PowerShell
$env:GEMINI_API_KEY="your-api-key-here"

# Linux/Mac
export GEMINI_API_KEY="your-api-key-here"
```

**Option 2: Config File**
Create or edit `config/local/env`:
```
GEMINI_API_KEY=your-api-key-here
```

### Demo Mode

If no API key is configured, the chatbot operates in **Intelligent Demo Mode** with:
- Pattern-based security responses
- SQL injection guidance
- XSS remediation steps
- CVSS scoring explanations
- Vulnerability prioritization advice

### Features

✅ **Real-time AI Chat** - Natural language security questions
✅ **Context-Aware** - Includes your current vulnerability stats
✅ **Markdown Support** - Code examples and formatted responses
✅ **Chat History** - Persistent conversation storage
✅ **Quick Actions** - Pre-built queries for common tasks

### Usage Examples

**Critical Vulnerabilities**
```
What are my critical vulnerabilities?
```

**Remediation Guidance**
```
How do I fix SQL injection in PHP?
```

**CVSS Explanation**
```
Explain CVSS 9.8 score
```

**Prioritization**
```
What should I fix first based on exploitability?
```

### API Limits

- Free tier: 60 requests per minute
- Rate limiting handled automatically
- Fallback to demo mode on errors

### Troubleshooting

**"API key not configured"**
- Ensure GEMINI_API_KEY is set in environment or config
- Restart PHP server after configuration changes

**"Rate limit exceeded"**
- Wait 60 seconds between batches of requests
- Free tier limit is 60 RPM

**Connection errors**
- Check internet connectivity
- Verify API key is valid
- Falls back to demo mode automatically

### Security

- API keys stored in environment variables (not in code)
- All requests use HTTPS
- Chat history tied to operator accounts
- No sensitive data sent to external APIs (only aggregate stats)

### Support

For issues or questions:
- Check logs in `tmp/` directory
- Review chatbot controller: `app/Controllers/Admin/Scanner/Chatbot.php`
- Review AI service: `app/Services/GeminiAI.php`
