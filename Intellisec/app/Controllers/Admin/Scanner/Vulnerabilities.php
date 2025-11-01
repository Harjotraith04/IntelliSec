<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Scanner Vulnerabilities Controller
 */

namespace Controllers\Admin\Scanner;

class Vulnerabilities extends \Controllers\Pages {
    use \Traits\ApiKeys;

    public function get(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        // Get filters from query parameters
        $filters = [];
        if ($f3->get('GET.severity')) {
            $filters['severity'] = $f3->get('GET.severity');
        }
        if ($f3->get('GET.status')) {
            $filters['status'] = $f3->get('GET.status');
        }
        if ($f3->get('GET.exploitable') !== null) {
            $filters['exploitable'] = $f3->get('GET.exploitable') == '1';
        }

        $vulnModel = new \Models\Scanner\Vulnerability();
        $vulnerabilities = $vulnModel->getAllVulnerabilities($apiKey, $filters);
        $statistics = $vulnModel->getVulnerabilityStatistics($apiKey);

        // Format vulnerability stats for UI
        $vulnStats = [
            'critical' => 0,
            'high' => 0,
            'medium' => 0,
            'low' => 0,
            'exploitable' => 0
        ];
        
        if (!empty($statistics)) {
            $stats = $statistics[0];
            $vulnStats = [
                'critical' => $stats['critical'] ?? 0,
                'high' => $stats['high'] ?? 0,
                'medium' => $stats['medium'] ?? 0,
                'low' => $stats['low'] ?? 0,
                'exploitable' => $stats['exploitable'] ?? 0
            ];
        }

        $this->params['vulnerabilities'] = $vulnerabilities;
        $this->params['vuln_stats'] = $vulnStats;
        $this->params['page_title'] = 'Vulnerabilities';
        $this->params['HTML_FILE'] = 'scanner/vulnerabilities.html';
        
        $this->render();
    }

    public function view(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();
        $vulnId = $params['id'];

        $vulnModel = new \Models\Scanner\Vulnerability();
        $vulnerability = $vulnModel->getVulnerabilityById($vulnId, $apiKey);

        // Get remediation suggestions
        $remediationModel = new \Models\Scanner\Remediation();
        $remediations = $remediationModel->getRemediationsByVulnerability($vulnId);

        // Get related threat intelligence
        if (!empty($vulnerability[0]['cve_id'])) {
            $threatModel = new \Models\Scanner\ThreatIntelligence();
            $threats = $threatModel->getThreatsByCVE($vulnerability[0]['cve_id']);
        } else {
            $threats = [];
        }

        $this->params['vulnerability'] = $vulnerability;
        $this->params['remediations'] = $remediations;
        $this->params['threats'] = $threats;
        $this->params['page_title'] = 'Vulnerability Details';
        $this->params['HTML_FILE'] = 'scanner/vulnerability_detail.html';
        
        $this->render();
    }
}
