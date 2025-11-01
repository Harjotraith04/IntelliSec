<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Gemini AI Service
 * Real AI integration with Google Gemini API
 */

namespace Services;

class GeminiAI {
    private $apiKey;
    private $apiEndpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-exp:generateContent';
    private $model = 'gemini-2.0-flash-exp';

    public function __construct() {
        // Get API key from config or environment
        $f3 = \Base::instance();
        $this->apiKey = $f3->get('GEMINI_API_KEY') ?: getenv('GEMINI_API_KEY');
        
        if (empty($this->apiKey)) {
            // Fallback to demo mode with instructive message
            $this->apiKey = 'DEMO_MODE';
        }
    }

    public function chat(string $userMessage, array $context = []): string {
        if ($this->apiKey === 'DEMO_MODE') {
            return $this->getDemoResponse($userMessage, $context);
        }

        try {
            $systemPrompt = $this->buildSystemPrompt($context);
            $fullPrompt = $systemPrompt . "\n\nUser Question: " . $userMessage;

            $response = $this->callGeminiAPI($fullPrompt);
            return $response;

        } catch (\Exception $e) {
            error_log('Gemini API Error: ' . $e->getMessage());
            return $this->getFallbackResponse($userMessage, $context);
        }
    }

    private function buildSystemPrompt(array $context): string {
        $prompt = "You are an advanced cybersecurity AI assistant for IntelliSec, a vulnerability scanning and security analytics platform. ";
        $prompt .= "You help security professionals analyze vulnerabilities, understand attack vectors, and provide remediation guidance.\n\n";
        
        $prompt .= "**Current Security Context:**\n";
        
        if (!empty($context['vulnerability_statistics'])) {
            $stats = $context['vulnerability_statistics'];
            $prompt .= "- Total Vulnerabilities: " . ($stats['total_vulnerabilities'] ?? 0) . "\n";
            $prompt .= "- Critical: " . ($stats['critical_count'] ?? 0) . "\n";
            $prompt .= "- High: " . ($stats['high_count'] ?? 0) . "\n";
            $prompt .= "- Medium: " . ($stats['medium_count'] ?? 0) . "\n";
            $prompt .= "- Exploitable: " . ($stats['exploitable_count'] ?? 0) . "\n";
            $prompt .= "- Average CVSS Score: " . round($stats['avg_cvss_score'] ?? 0, 1) . "\n\n";
        }

        if (!empty($context['top_vulnerabilities'])) {
            $prompt .= "**Recent Critical Vulnerabilities:**\n";
            foreach (array_slice($context['top_vulnerabilities'], 0, 5) as $vuln) {
                $prompt .= "- " . $vuln['title'] . " (Severity: " . $vuln['severity'] . ", CVSS: " . $vuln['cvss_score'] . ")\n";
            }
            $prompt .= "\n";
        }

        if (!empty($context['scan_targets'])) {
            $prompt .= "**Monitored Targets:** " . count($context['scan_targets']) . " systems\n\n";
        }

        $prompt .= "**Your Capabilities:**\n";
        $prompt .= "- Explain vulnerabilities and their impacts\n";
        $prompt .= "- Provide remediation recommendations\n";
        $prompt .= "- Analyze attack paths and exploitation scenarios\n";
        $prompt .= "- Suggest security best practices\n";
        $prompt .= "- Help prioritize vulnerability fixes\n";
        $prompt .= "- Interpret CVSS scores and CVE details\n\n";
        
        $prompt .= "Provide clear, actionable security advice. Use markdown formatting for better readability.";
        
        return $prompt;
    }

    private function callGeminiAPI(string $prompt): string {
        $url = $this->apiEndpoint . '?key=' . $this->apiKey;

        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 2048,
            ],
            'safetySettings' => [
                [
                    'category' => 'HARM_CATEGORY_HARASSMENT',
                    'threshold' => 'BLOCK_ONLY_HIGH'
                ],
                [
                    'category' => 'HARM_CATEGORY_HATE_SPEECH',
                    'threshold' => 'BLOCK_ONLY_HIGH'
                ],
                [
                    'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                    'threshold' => 'BLOCK_ONLY_HIGH'
                ],
                [
                    'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                    'threshold' => 'BLOCK_ONLY_HIGH'
                ]
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            throw new \Exception('Curl error: ' . curl_error($ch));
        }
        
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new \Exception('API returned status code: ' . $httpCode);
        }

        $responseData = json_decode($response, true);
        
        if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
            return $responseData['candidates'][0]['content']['parts'][0]['text'];
        }

        throw new \Exception('Invalid API response format');
    }

    private function getDemoResponse(string $message, array $context): string {
        $message = strtolower($message);
        
        // Pattern-based intelligent responses
        if (preg_match('/\b(sql injection|sqli)\b/i', $message)) {
            return $this->getSQLInjectionResponse($context);
        }
        
        if (preg_match('/\b(xss|cross.site.scripting)\b/i', $message)) {
            return $this->getXSSResponse();
        }
        
        if (preg_match('/\b(critical|severity|risk)\b/i', $message)) {
            return $this->getCriticalVulnerabilitiesResponse($context);
        }
        
        if (preg_match('/\b(remediation|fix|patch)\b/i', $message)) {
            return $this->getRemediationGuidance($context);
        }
        
        if (preg_match('/\b(cvss|score)\b/i', $message)) {
            return $this->getCVSSExplanation($context);
        }

        if (preg_match('/\b(scan|scanning)\b/i', $message)) {
            return $this->getScanningGuidance();
        }

        return $this->getGeneralSecurityResponse($context);
    }

    private function getSQLInjectionResponse(array $context): string {
        return "## SQL Injection Vulnerabilities\n\n" .
               "SQL injection is a **critical security vulnerability** (CVSS 9.8) that allows attackers to:\n\n" .
               "### Attack Scenarios:\n" .
               "- Bypass authentication and login as admin\n" .
               "- Extract sensitive database information\n" .
               "- Modify or delete database records\n" .
               "- Execute remote commands on the server\n\n" .
               "### Immediate Remediation Steps:\n" .
               "1. **Use Parameterized Queries**: Replace string concatenation with prepared statements\n" .
               "2. **Input Validation**: Implement whitelist validation for all user inputs\n" .
               "3. **Least Privilege**: Ensure database accounts have minimal permissions\n" .
               "4. **WAF Deployment**: Add Web Application Firewall rules\n\n" .
               "### Example Fix (PHP PDO):\n" .
               "```php\n" .
               "// Vulnerable code:\n" .
               "// \$sql = \"SELECT * FROM users WHERE id = \" . \$_GET['id'];\n\n" .
               "// Secure code:\n" .
               "\$stmt = \$pdo->prepare('SELECT * FROM users WHERE id = :id');\n" .
               "\$stmt->execute(['id' => \$_GET['id']]);\n" .
               "```\n\n" .
               "**Priority:** CRITICAL - Fix within 24 hours";
    }

    private function getXSSResponse(): string {
        return "## Cross-Site Scripting (XSS) Vulnerabilities\n\n" .
               "XSS allows attackers to inject malicious JavaScript into web pages viewed by other users.\n\n" .
               "### Types of XSS:\n" .
               "- **Stored XSS**: Malicious script stored in database (most dangerous)\n" .
               "- **Reflected XSS**: Script reflected from URL parameters\n" .
               "- **DOM-based XSS**: Client-side script manipulation\n\n" .
               "### Impact:\n" .
               "- Session hijacking and cookie theft\n" .
               "- Keylogging user inputs\n" .
               "- Defacement of web pages\n" .
               "- Phishing attacks\n\n" .
               "### Remediation:\n" .
               "1. **Output Encoding**: HTML-encode all user-generated content\n" .
               "2. **Content Security Policy**: Implement strict CSP headers\n" .
               "3. **Input Validation**: Sanitize on input, encode on output\n" .
               "4. **HTTPOnly Cookies**: Prevent JavaScript access to session cookies\n\n" .
               "**Recommended CSP Header:**\n" .
               "```\n" .
               "Content-Security-Policy: default-src 'self'; script-src 'self'; object-src 'none'\n" .
               "```";
    }

    private function getCriticalVulnerabilitiesResponse(array $context): string {
        $stats = $context['vulnerability_statistics'] ?? [];
        $critical = $stats['critical_count'] ?? 0;
        $high = $stats['high_count'] ?? 0;
        
        $response = "## Current Security Posture Analysis\n\n";
        $response .= "### Vulnerability Breakdown:\n";
        $response .= "- **Critical Vulnerabilities:** {$critical}\n";
        $response .= "- **High Severity:** {$high}\n";
        $response .= "- **Total Issues:** " . ($stats['total_vulnerabilities'] ?? 0) . "\n";
        $response .= "- **Exploitable:** " . ($stats['exploitable_count'] ?? 0) . "\n\n";
        
        if ($critical > 0) {
            $response .= "### ⚠️ URGENT ACTION REQUIRED\n";
            $response .= "You have **{$critical} critical vulnerabilities** that require immediate attention!\n\n";
            $response .= "**Recommended Priority:**\n";
            $response .= "1. Address all CRITICAL issues within 24-48 hours\n";
            $response .= "2. Fix HIGH severity issues within 1 week\n";
            $response .= "3. Plan remediation for MEDIUM issues within 30 days\n\n";
        } else {
            $response .= "### ✅ Good News!\n";
            $response .= "No critical vulnerabilities detected. Focus on high and medium severity issues.\n\n";
        }
        
        $response .= "### Next Steps:\n";
        $response .= "1. Review the vulnerability details in the Vulnerabilities section\n";
        $response .= "2. Prioritize based on CVSS score and exploitability\n";
        $response .= "3. Check for available patches and updates\n";
        $response .= "4. Implement compensating controls if patches aren't available";
        
        return $response;
    }

    private function getRemediationGuidance(array $context): string {
        return "## Vulnerability Remediation Strategy\n\n" .
               "### Prioritization Framework:\n\n" .
               "**1. Risk-Based Prioritization:**\n" .
               "- CVSS Score ≥ 9.0: Fix within 24-48 hours\n" .
               "- CVSS Score 7.0-8.9: Fix within 7 days\n" .
               "- CVSS Score 4.0-6.9: Fix within 30 days\n" .
               "- Has public exploit: Move up one priority level\n\n" .
               "**2. Quick Wins:**\n" .
               "- Update outdated software versions\n" .
               "- Enable security features (HTTPS, security headers)\n" .
               "- Remove default credentials\n" .
               "- Disable unnecessary services\n\n" .
               "**3. Defense in Depth:**\n" .
               "- Implement WAF rules\n" .
               "- Enable rate limiting\n" .
               "- Add input validation\n" .
               "- Deploy security monitoring\n\n" .
               "**4. Verification:**\n" .
               "- Re-scan after remediation\n" .
               "- Verify fixes in production\n" .
               "- Update security documentation\n" .
               "- Train development team\n\n" .
               "Would you like specific remediation steps for a particular vulnerability?";
    }

    private function getCVSSExplanation(array $context): string {
        $avgScore = round($context['vulnerability_statistics']['avg_cvss_score'] ?? 0, 1);
        
        return "## Understanding CVSS Scores\n\n" .
               "CVSS (Common Vulnerability Scoring System) rates vulnerability severity from 0.0 to 10.0\n\n" .
               "### Severity Ratings:\n" .
               "- **0.0**: None\n" .
               "- **0.1-3.9**: Low (💚 Green)\n" .
               "- **4.0-6.9**: Medium (💛 Yellow)\n" .
               "- **7.0-8.9**: High (🧡 Orange)\n" .
               "- **9.0-10.0**: Critical (❤️ Red)\n\n" .
               "### Your Current Average: **{$avgScore}**\n\n" .
               "### CVSS Metrics Explained:\n" .
               "- **Attack Vector (AV)**: Network, Adjacent, Local, Physical\n" .
               "- **Attack Complexity (AC)**: Low or High\n" .
               "- **Privileges Required (PR)**: None, Low, High\n" .
               "- **User Interaction (UI)**: None or Required\n" .
               "- **Scope (S)**: Unchanged or Changed\n" .
               "- **Impact**: Confidentiality, Integrity, Availability (C/I/A)\n\n" .
               "**Example CVSS Vector:**\n" .
               "`CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:H/I:H/A:H` = 9.8 (Critical)\n\n" .
               "This means: Network exploitable, Low complexity, No privileges needed, No user interaction, High impact on C/I/A";
    }

    private function getScanningGuidance(): string {
        return "## Vulnerability Scanning Best Practices\n\n" .
               "### Scan Types:\n\n" .
               "**1. Discovery Scan** (Fast, 5-10 minutes)\n" .
               "- Port scanning with Nmap\n" .
               "- Service detection\n" .
               "- OS fingerprinting\n\n" .
               "**2. Quick Scan** (Medium, 15-30 minutes)\n" .
               "- Basic vulnerability checks\n" .
               "- Common CVE detection\n" .
               "- Nikto web scanning\n\n" .
               "**3. Full Scan** (Comprehensive, 1-4 hours)\n" .
               "- Deep vulnerability analysis\n" .
               "- OpenVAS/Nessus complete checks\n" .
               "- Nuclei template scanning\n" .
               "- Manual verification\n\n" .
               "### Scheduling Recommendations:\n" .
               "- **Critical Systems**: Daily quick scans, weekly full scans\n" .
               "- **Production Servers**: Weekly scans during maintenance windows\n" .
               "- **Development**: After each deployment\n\n" .
               "### Scan Configuration Tips:\n" .
               "- Use authenticated scanning when possible\n" .
               "- Scan from multiple perspectives (internal/external)\n" .
               "- Enable safe checks only in production\n" .
               "- Schedule during low-traffic periods\n" .
               "- Always notify stakeholders before scanning";
    }

    private function getGeneralSecurityResponse(array $context): string {
        $totalVulns = $context['vulnerability_statistics']['total_vulnerabilities'] ?? 0;
        
        return "## IntelliSec AI Security Assistant\n\n" .
               "I'm here to help you with vulnerability analysis and security questions!\n\n" .
               "### Current System Status:\n" .
               "- **Total Vulnerabilities Detected:** {$totalVulns}\n" .
               "- **Targets Monitored:** " . ($context['total_targets'] ?? 0) . "\n\n" .
               "### I can help you with:\n" .
               "- 🔍 Explaining specific vulnerabilities\n" .
               "- 🛠️ Providing remediation guidance\n" .
               "- 📊 Analyzing CVSS scores and risk levels\n" .
               "- 🎯 Prioritizing vulnerability fixes\n" .
               "- 🔐 Security best practices\n" .
               "- 🚀 Scan configuration advice\n\n" .
               "### Try asking:\n" .
               "- \"What are the critical vulnerabilities?\"\n" .
               "- \"How do I fix SQL injection?\"\n" .
               "- \"Explain CVSS scoring\"\n" .
               "- \"What should I prioritize?\"\n" .
               "- \"How often should I scan?\"\n\n" .
               "What would you like to know about your security posture?";
    }

    private function getFallbackResponse(string $message, array $context): string {
        return "I apologize, but I'm experiencing connectivity issues with the AI service. " .
               "However, I can still provide general security guidance based on your current scan results.\n\n" .
               "Please check your Gemini API key configuration or try again later.\n\n" .
               "In the meantime, you can:\n" .
               "- Review the Vulnerabilities section for detailed findings\n" .
               "- Check the Attack Paths for exploitation scenarios\n" .
               "- Generate reports for comprehensive analysis\n\n" .
               "**Note:** To enable full AI capabilities, add your Gemini API key to the configuration.";
    }
}
