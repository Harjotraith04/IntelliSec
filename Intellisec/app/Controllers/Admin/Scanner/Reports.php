<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Reports Controller
 */

namespace Controllers\Admin\Scanner;

class Reports extends \Controllers\Pages {
    use \Traits\ApiKeys;

    public function get(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        $reportModel = new \Models\Scanner\Report();
        $reports = $reportModel->getAllReports($apiKey);

        // Calculate statistics
        $stats = [
            'executive' => 0,
            'technical' => 0,
            'compliance' => 0
        ];

        foreach ($reports as $report) {
            if ($report['report_type'] == 'Executive') {
                $stats['executive']++;
            } elseif ($report['report_type'] == 'Technical') {
                $stats['technical']++;
            } elseif ($report['report_type'] == 'Compliance') {
                $stats['compliance']++;
            }
        }

        $this->params['reports'] = $reports;
        $this->params['stats'] = $stats;
        $this->params['page_title'] = 'Security Reports';
        $this->params['HTML_FILE'] = 'scanner/reports.html';
        
        $this->render();
    }

    public function view(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();
        $reportId = $params['id'];

        $reportModel = new \Models\Scanner\Report();
        $report = $reportModel->getReportById($reportId, $apiKey);

        $this->params['report'] = $report;
        $this->params['page_title'] = 'Report Details';
        $this->params['HTML_FILE'] = 'scanner/report_detail.html';
        
        $this->render();
    }

    public function generate(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        if ($f3->get('POST.action') === 'generate_report') {
            $reportModel = new \Models\Scanner\Report();
            
            $data = [
                'scan_id' => $f3->get('POST.scan_id'),
                'report_type' => $f3->get('POST.report_type'),
                'format' => $f3->get('POST.format'),
                'generated_by' => $f3->get('SESSION.operator_id')
            ];

            try {
                $reportId = $reportModel->generateReport($data);
                $f3->reroute('/scanner/reports/' . $reportId . '?success=Report generated successfully');
            } catch (\Exception $e) {
                $f3->set('error', 'Failed to generate report: ' . $e->getMessage());
            }
        }

        // Get scans for dropdown
        $scanModel = new \Models\Scanner\Scan();
        $scans = $scanModel->getAllScans($apiKey, 100, 0);

        $this->params['scans'] = $scans;
        $this->params['page_title'] = 'Generate Report';
        $this->params['HTML_FILE'] = 'scanner/report_generate.html';
        
        $this->render();
    }
}
