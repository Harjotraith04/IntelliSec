<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Chat History Model
 */

namespace Models\Scanner;

class ChatHistory extends \Models\BaseSql {
    protected $DB_TABLE_NAME = 'chat_history';

    public function saveMessage(int $operatorId, string $role, string $message): int {
        $this->operator_id = $operatorId;
        $this->role = $role; // 'user' or 'assistant'
        $this->message = $message;
        $this->save();
        
        return $this->id;
    }

    public function getChatHistory(int $operatorId, int $limit = 50): array {
        $params = [
            ':operator_id' => $operatorId,
            ':limit' => $limit
        ];
        
        $query = '
            SELECT * FROM chat_history
            WHERE operator_id = :operator_id
            ORDER BY created_at DESC
            LIMIT :limit
        ';
        
        $results = $this->execQuery($query, $params);
        return array_reverse($results); // Return oldest first
    }

    public function clearHistory(int $operatorId): void {
        $params = [':operator_id' => $operatorId];
        
        $query = 'DELETE FROM chat_history WHERE operator_id = :operator_id';
        $this->execQuery($query, $params);
    }
}
