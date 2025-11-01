<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * AI Chatbot Controller with Gemini API
 */

namespace Controllers\Admin\Scanner;

class Chatbot extends \Controllers\Pages {
    use \Traits\ApiKeys;

    public function get(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();

        // Get chat history
        $chatModel = new \Models\Scanner\ChatHistory();
        $operatorId = $f3->get('SESSION.operator_id');
        $chatHistory = $chatModel->getChatHistory($operatorId, 50);

        // Get recent vulnerabilities for context
        $vulnModel = new \Models\Scanner\Vulnerability();
        $recentVulns = $vulnModel->getTopVulnerabilities($apiKey, 10);

        $this->params['chat_history'] = $chatHistory;
        $this->params['recent_vulns'] = $recentVulns;
        $this->params['page_title'] = 'AI Security Assistant';
        $this->params['HTML_FILE'] = 'scanner/chatbot.html';
        
        $this->render();
    }

    public function sendMessage(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $apiKey = $this->getApiKey();
        
        header('Content-Type: application/json');

        $message = $f3->get('POST.message');
        $operatorId = $f3->get('SESSION.operator_id');

        if (empty($message)) {
            echo json_encode(['error' => 'Message cannot be empty']);
            return;
        }

        try {
            // Save user message
            $chatModel = new \Models\Scanner\ChatHistory();
            $chatModel->saveMessage($operatorId, 'user', $message);

            // Get context from database
            $context = $this->buildSecurityContext($apiKey);

            // Call Gemini API
            $geminiService = new \Services\GeminiAI();
            $response = $geminiService->chat($message, $context);

            // Save AI response
            $chatModel->saveMessage($operatorId, 'assistant', $response);

            echo json_encode([
                'success' => true,
                'response' => $response,
                'timestamp' => date('Y-m-d H:i:s')
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'error' => 'Failed to get AI response: ' . $e->getMessage()
            ]);
        }
    }

    private function buildSecurityContext(int $apiKey): array {
        $vulnModel = new \Models\Scanner\Vulnerability();
        $scanModel = new \Models\Scanner\Scan();
        $targetModel = new \Models\Scanner\Target();

        $vulnStats = $vulnModel->getVulnerabilityStatistics($apiKey);
        $recentScans = $scanModel->getRecentScans($apiKey, 5);
        $targets = $targetModel->getAllTargets($apiKey);
        $topVulns = $vulnModel->getTopVulnerabilities($apiKey, 5);

        return [
            'vulnerability_statistics' => $vulnStats[0] ?? [],
            'recent_scans' => $recentScans,
            'scan_targets' => array_slice($targets, 0, 5),
            'top_vulnerabilities' => $topVulns,
            'total_targets' => count($targets)
        ];
    }

    public function clearHistory(\Base $f3, array $params): void {
        $this->isAllowedToManageResources();
        $operatorId = $f3->get('SESSION.operator_id');

        $chatModel = new \Models\Scanner\ChatHistory();
        $chatModel->clearHistory($operatorId);

        echo json_encode(['success' => true]);
    }
}
