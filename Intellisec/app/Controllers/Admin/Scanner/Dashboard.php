<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Vulnerability Scanner - Dashboard (NO DATABASE VERSION)
 */

namespace Controllers\Admin\Scanner;

class Dashboard extends \Controllers\Pages {
    use \Traits\ApiKeys;

    public function get(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        
        // Get dummy data (no database)
        $stats = $this->getStatistics();
        $recentScans = $this->getRecentScans();
        $topVulnerabilities = $this->getTopVulnerabilities();
        $attackPaths = $this->getAttackPaths();
        
        $f3->set('stats', $stats);
        $f3->set('recentScans', $recentScans);
        $f3->set('topVulnerabilities', $topVulnerabilities);
        $f3->set('attackPaths', $attackPaths);
        $f3->set('riskScore', $this->calculateRiskScore($stats));
        
        $this->params['stats'] = $stats;
        $this->params['recent_scans'] = $recentScans;
        $this->params['top_vulnerabilities'] = $topVulnerabilities;
        $this->params['attack_paths'] = $attackPaths;
        $this->params['risk_score'] = $this->calculateRiskScore($stats);
        $this->params['page_title'] = 'Scanner Dashboard';

        $this->params['HTML_FILE'] = 'scanner/dashboard.html';
        $this->render();
    }
    
    private function getStatistics(): array {
        return [
            'total_targets' => 5,
            'active_scans' => 2,
            'total_vulnerabilities' => 23,
            'critical_count' => 6,
            'high_count' => 8,
            'medium_count' => 5,
            'low_count' => 4,
            'scans_today' => 3,
            'scans_week' => 12
        ];
    }
    
    private function getRecentScans(): array {
        return [
            [
                'id' => 1,
                'target_name' => 'example.com',
                'target_url' => 'https://example.com',
                'tool' => 'Nmap + Nikto',
                'status' => 'completed',
                'vulnerability_count' => 8,
                'critical_count' => 2,
                'started_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'completed_at' => date('Y-m-d H:i:s', strtotime('-1 hour 45 minutes')),
                'duration' => '15m 32s'
            ],
            [
                'id' => 2,
                'target_name' => 'api.test.com',
                'target_url' => 'https://api.test.com',
                'tool' => 'Nuclei',
                'status' => 'running',
                'vulnerability_count' => 0,
                'critical_count' => 0,
                'started_at' => date('Y-m-d H:i:s', strtotime('-30 minutes')),
                'completed_at' => null,
                'duration' => 'In progress...'
            ],
            [
                'id' => 3,
                'target_name' => 'Internal Server',
                'target_url' => '192.168.1.100',
                'tool' => 'OpenVAS',
                'status' => 'completed',
                'vulnerability_count' => 15,
                'critical_count' => 4,
                'started_at' => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'completed_at' => date('Y-m-d H:i:s', strtotime('-4 hours 18 minutes')),
                'duration' => '42m 18s'
            ]
        ];
    }
    
    private function getTopVulnerabilities(): array {
        return [
            [
                'id' => 1,
                'title' => 'SQL Injection in Login Form',
                'severity' => 'Critical',
                'cvss_score' => 9.8,
                'cve_id' => 'CVE-2024-1234',
                'target_name' => 'example.com',
                'status' => 'open',
                'is_exploitable' => true,
                'first_seen' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            ],
            [
                'id' => 2,
                'title' => 'Remote Code Execution via File Upload',
                'severity' => 'Critical',
                'cvss_score' => 10.0,
                'cve_id' => 'CVE-2024-5678',
                'target_name' => 'Internal Server',
                'status' => 'open',
                'is_exploitable' => true,
                'first_seen' => date('Y-m-d H:i:s', strtotime('-5 hours'))
            ],
            [
                'id' => 3,
                'title' => 'Cross-Site Scripting (XSS) in Search',
                'severity' => 'High',
                'cvss_score' => 7.5,
                'cve_id' => 'CVE-2024-9012',
                'target_name' => 'example.com',
                'status' => 'in_progress',
                'is_exploitable' => false,
                'first_seen' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            ],
            [
                'id' => 4,
                'title' => 'Server-Side Request Forgery (SSRF)',
                'severity' => 'High',
                'cvss_score' => 8.6,
                'cve_id' => 'CVE-2024-3456',
                'target_name' => 'api.test.com',
                'status' => 'open',
                'is_exploitable' => true,
                'first_seen' => date('Y-m-d H:i:s', strtotime('-1 hour'))
            ],
            [
                'id' => 5,
                'title' => 'Exposed Admin Panel',
                'severity' => 'Medium',
                'cvss_score' => 6.5,
                'cve_id' => null,
                'target_name' => 'example.com',
                'status' => 'open',
                'is_exploitable' => false,
                'first_seen' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            ]
        ];
    }
    
    private function getAttackPaths(): array {
        return [
            [
                'id' => 1,
                'name' => 'Admin Panel Compromise',
                'severity' => 'Critical',
                'complexity' => 'Low',
                'impact' => 'Complete system takeover',
                'steps' => [
                    'SQL Injection in login form',
                    'Database credentials dump',
                    'Admin credentials extraction',
                    'Full admin access'
                ],
                'target_name' => 'example.com'
            ],
            [
                'id' => 2,
                'name' => 'Server Takeover',
                'severity' => 'Critical',
                'complexity' => 'Medium',
                'impact' => 'Root access to server',
                'steps' => [
                    'File upload vulnerability',
                    'Malicious PHP shell upload',
                    'Remote code execution',
                    'Privilege escalation',
                    'Root access achieved'
                ],
                'target_name' => 'Internal Server'
            ],
            [
                'id' => 3,
                'name' => 'Data Exfiltration',
                'severity' => 'High',
                'complexity' => 'Low',
                'impact' => 'Customer data breach',
                'steps' => [
                    'SSRF vulnerability exploit',
                    'Internal network access',
                    'Database server discovery',
                    'Data exfiltration'
                ],
                'target_name' => 'api.test.com'
            ]
        ];
    }

    private function calculateRiskScore(array $stats): int {
        $critical = $stats['critical_count'] ?? 0;
        $high = $stats['high_count'] ?? 0;
        $medium = $stats['medium_count'] ?? 0;
        $low = $stats['low_count'] ?? 0;

        // Weighted risk calculation
        $score = ($critical * 25) + ($high * 10) + ($medium * 3) + ($low * 1);
        
        // Normalize to 0-100
        $riskScore = min(100, $score);
        
        return (int) $riskScore;
    }
}

