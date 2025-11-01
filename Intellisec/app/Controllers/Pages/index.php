<?php

namespace Controllers;

/**
 * Pages facade class used by page-like controllers.
 * Provides rendering and access helpers expected by admin modules.
 */
abstract class Pages extends Base {
    use \Traits\ApiKeys;

    /** @var array<string,mixed> */
    protected array $params = [];

    /**
     * Render a frontend template using the layout engine.
     */
    protected function render(): void {
        $view = new \Views\Frontend();
        $view->data = $this->params;
        echo $view->render();
    }

    /**
     * Ensure the current operator is allowed to manage resources.
     * For the scanner demo we only require a logged-in operator.
     */
    protected function isAllowedToManageResources(): void {
        $currentOperator = $this->f3->get('CURRENT_USER');
        if (!$currentOperator) {
            $this->f3->reroute('/login');
        }
    }

    /**
     * Return API key id for current operator or throw 403-style reroute.
     */
    protected function getApiKey(): int {
        $apiKeyId = $this->getCurrentOperatorApiKeyId();
        if ($apiKeyId === null) {
            // Allow accessing scanner pages without forcing API key, but keep a value
            // Fallback to test id from config when available, otherwise redirect to API page.
            $testId = $this->f3->get('TEST_API_KEY_ID');
            if ($testId) {
                return (int) $testId;
            }

            $this->f3->reroute('/api');
            exit; // safety for static analysis
        }

        return (int) $apiKeyId;
    }
}
