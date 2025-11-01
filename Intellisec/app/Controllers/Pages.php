<?php

namespace Controllers;

/**
 * PSR-4 friendly alias so autoloader can resolve \Controllers\Pages as a class.
 */
abstract class Pages extends Base {
    use \Traits\ApiKeys;

    /** @var array<string,mixed> */
    protected array $params = [];

    protected function render(): void {
        $view = new \Views\Frontend();
        $view->data = $this->params;
        echo $view->render();
    }

    protected function isAllowedToManageResources(): void {
        $currentOperator = $this->f3->get('CURRENT_USER');
        if (!$currentOperator) {
            $this->f3->reroute('/login');
        }
    }

    protected function getApiKey(): int {
        $apiKeyId = $this->getCurrentOperatorApiKeyId();
        if ($apiKeyId === null) {
            $testId = $this->f3->get('TEST_API_KEY_ID');
            if ($testId) {
                return (int) $testId;
            }
            $this->f3->reroute('/api');
            exit;
        }
        return (int) $apiKeyId;
    }
}


