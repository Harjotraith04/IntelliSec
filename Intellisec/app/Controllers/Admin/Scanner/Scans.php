<?php

/**
 * IntelliSec ~ Advanced Security Analytics  
 * Copyright (c) IntelliSec Technologies
 *
 * Scanner Scans Controller
 */

namespace Controllers\Admin\Scanner;

class Scans extends \Controllers\Pages {
    use \Traits\ApiKeys;

    public function get(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        $scanModel = new \Models\Scanner\Scan();
        $scans = $scanModel->getAllScans($apiKey, 100, 0);

        // Calculate statistics
        $scanStats = [
            'total' => count($scans),
            'running' => 0,
            'queued' => 0,
            'completed' => 0
        ];

        $hasRunningScans = false;
        foreach ($scans as &$scan) {
            if ($scan['status'] == 'Running') {
                $scanStats['running']++;
                $hasRunningScans = true;
            } elseif ($scan['status'] == 'Queued') {
                $scanStats['queued']++;
            } elseif ($scan['status'] == 'Completed') {
                $scanStats['completed']++;
            }
            
            // Format tools as comma-separated string if array
            if (isset($scan['tools']) && is_array($scan['tools'])) {
                $scan['tools'] = implode(', ', $scan['tools']);
            }
        }

        $this->params['scans'] = $scans;
        $this->params['scan_stats'] = $scanStats;
        $this->params['has_running_scans'] = $hasRunningScans;
        $this->params['page_title'] = 'Security Scans';
        $this->params['HTML_FILE'] = 'scanner/scans.html';
        
        $this->render();
    }

    public function view(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();
        $scanId = $params['id'];

        $scanModel = new \Models\Scanner\Scan();
        $vulnModel = new \Models\Scanner\Vulnerability();

        $scan = $scanModel->getScanById($scanId, $apiKey);
        $scanResults = $scanModel->getScanResults($scanId, $apiKey);
        $vulnerabilities = $vulnModel->getAllVulnerabilities($apiKey, ['scan_id' => $scanId]);

        // Group vulnerabilities by severity
        $vulnBySeverity = [
            'critical' => [],
            'high' => [],
            'medium' => [],
            'low' => [],
            'info' => []
        ];

        foreach ($vulnerabilities as $vuln) {
            $severity = $vuln['severity'] ?? 'info';
            $vulnBySeverity[$severity][] = $vuln;
        }

        $this->params['scan'] = $scan;
        $this->params['scan_results'] = $scanResults;
        $this->params['vulnerabilities'] = $vulnerabilities;
        $this->params['vuln_by_severity'] = $vulnBySeverity;
        $this->params['page_title'] = 'Scan Details';
        $this->params['HTML_FILE'] = 'scanner/scan_detail.html';
        
        $this->render();
    }

    public function launch(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        if ($f3->get('POST.action') === 'launch_scan') {
            $scanModel = new \Models\Scanner\Scan();
            
            $data = [
                'key' => $apiKey,
                'target_id' => $f3->get('POST.target_id'),
                'scan_name' => $f3->get('POST.scan_name'),
                'scan_type' => $f3->get('POST.scan_type'),
                'created_by' => $f3->get('SESSION.operator_id'),
                'scan_config' => [
                    'tools' => $f3->get('POST.tools') ?? ['nmap', 'nuclei'],
                    'max_threads' => $f3->get('POST.max_threads') ?? 10,
                    'timeout' => $f3->get('POST.timeout') ?? 3600
                ]
            ];

            try {
                $scanId = $scanModel->createScan($data);
                
                // Simulate scan start (in real scenario, this would queue the scan)
                $scanModel->updateScanStatus($scanId, 'queued', 0);
                
                $f3->reroute('/scanner/scans/' . $scanId . '?success=Scan queued successfully');
            } catch (\Exception $e) {
                $f3->set('error', 'Failed to launch scan: ' . $e->getMessage());
            }
        }

        // Get targets for dropdown
        $targetModel = new \Models\Scanner\Target();
        $targets = $targetModel->getAllTargets($apiKey);

        $this->params['targets'] = $targets;
        $this->params['page_title'] = 'Launch New Scan';
        $this->params['HTML_FILE'] = 'scanner/scan_launch.html';
        
        $this->render();
    }
}
