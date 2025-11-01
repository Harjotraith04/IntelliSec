<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Scanner Targets Controller
 */

namespace Controllers\Admin\Scanner;

class Targets extends \Controllers\Pages {
    use \Traits\ApiKeys;

    public function get(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        $targetModel = new \Models\Scanner\Target();
        $targets = $targetModel->getAllTargets($apiKey);
        $prioritySummary = $targetModel->getTargetsPrioritySummary($apiKey);

        $this->params['targets'] = $targets;
        $this->params['priority_summary'] = $prioritySummary;
        $this->params['page_title'] = 'Scan Targets';
        $this->params['HTML_FILE'] = 'scanner/targets.html';
        
        $this->render();
    }

    public function add(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        if ($f3->get('POST.action') === 'add_target') {
            $targetModel = new \Models\Scanner\Target();
            
            $data = [
                'key' => $apiKey,
                'target_type' => $f3->get('POST.target_type'),
                'target_value' => $f3->get('POST.target_value'),
                'name' => $f3->get('POST.name'),
                'description' => $f3->get('POST.description'),
                'priority' => $f3->get('POST.priority'),
                'is_active' => $f3->get('POST.is_active') === '1'
            ];

            try {
                $targetId = $targetModel->addTarget($data);
                $f3->reroute('/scanner/targets?success=Target added successfully');
            } catch (\Exception $e) {
                $f3->set('error', 'Failed to add target: ' . $e->getMessage());
            }
        }

        $this->params['page_title'] = 'Add Scan Target';
        $this->params['HTML_FILE'] = 'scanner/target_form.html';
        $this->render();
    }

    public function view(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();
        $targetId = $params['id'];

        $targetModel = new \Models\Scanner\Target();
        $vulnModel = new \Models\Scanner\Vulnerability();
        $scanModel = new \Models\Scanner\Scan();

        $target = $targetModel->getTargetById($targetId, $apiKey);
        $statistics = $targetModel->getTargetStatistics($targetId, $apiKey);
        $vulnerabilities = $vulnModel->getVulnerabilitiesByTarget($targetId, $apiKey);

        $this->params['target'] = $target;
        $this->params['statistics'] = $statistics;
        $this->params['vulnerabilities'] = $vulnerabilities;
        $this->params['page_title'] = 'Target Details';
        $this->params['HTML_FILE'] = 'scanner/target_detail.html';
        
        $this->render();
    }
}
