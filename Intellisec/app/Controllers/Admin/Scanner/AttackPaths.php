<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Attack Paths Controller
 */

namespace Controllers\Admin\Scanner;

class AttackPaths extends \Controllers\Pages {
    use \Traits\ApiKeys;

    public function get(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        $attackPathModel = new \Models\Scanner\AttackPath();
        $attackPaths = $attackPathModel->getAllAttackPaths($apiKey);

        // Calculate statistics
        $stats = [
            'critical' => 0,
            'exploitable' => 0,
            'avg_steps' => 0
        ];

        $totalSteps = 0;
        foreach ($attackPaths as &$path) {
            if ($path['severity'] == 'Critical') {
                $stats['critical']++;
            }
            if ($path['exploitability'] == 'High' || $path['exploitability'] == 'Critical') {
                $stats['exploitable']++;
            }
            
            // Decode steps JSON if present
            if (isset($path['steps']) && is_string($path['steps'])) {
                $path['steps'] = json_decode($path['steps'], true) ?: [];
                $path['step_count'] = count($path['steps']);
                $totalSteps += $path['step_count'];
            }
            
            // Decode mitigation JSON if present
            if (isset($path['mitigation']) && is_string($path['mitigation'])) {
                $path['mitigation'] = json_decode($path['mitigation'], true) ?: [];
            }
        }

        if (count($attackPaths) > 0) {
            $stats['avg_steps'] = round($totalSteps / count($attackPaths), 1);
        }

        $this->params['attack_paths'] = $attackPaths;
        $this->params['stats'] = $stats;
        $this->params['page_title'] = 'Attack Paths';
        $this->params['HTML_FILE'] = 'scanner/attack_paths.html';
        
        $this->render();
    }

    public function view(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();
        $pathId = $params['id'];

        $attackPathModel = new \Models\Scanner\AttackPath();
        $attackPath = $attackPathModel->getAttackPathById($pathId, $apiKey);
        $vulnerabilities = $attackPathModel->getAttackPathVulnerabilities($pathId);

        $this->params['attack_path'] = $attackPath;
        $this->params['vulnerabilities'] = $vulnerabilities;
        $this->params['page_title'] = 'Attack Path Details';
        $this->params['HTML_FILE'] = 'scanner/attack_path_detail.html';
        
        $this->render();
    }
}
