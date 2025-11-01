<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Remediation Model
 */

namespace Models\Scanner;

class Remediation extends \Models\BaseSql {
    protected $DB_TABLE_NAME = 'remediation';

    public function getRemediationsByVulnerability(int $vulnerabilityId): array {
        $params = [':vulnerability_id' => $vulnerabilityId];
        
        $query = '
            SELECT * FROM remediation
            WHERE vulnerability_id = :vulnerability_id
            ORDER BY priority DESC, created_at DESC
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getAllRemediations(int $apiKey, string $status = null): array {
        $params = [':api_key' => $apiKey];
        $conditions = ['st.key = :api_key'];
        
        if ($status) {
            $conditions[] = 'r.status = :status';
            $params[':status'] = $status;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $query = "
            SELECT 
                r.*,
                v.title as vulnerability_title,
                v.severity as vulnerability_severity,
                st.name as target_name
            FROM remediation r
            JOIN vulnerabilities v ON r.vulnerability_id = v.id
            JOIN scan_targets st ON v.target_id = st.id
            WHERE $whereClause
            ORDER BY r.priority DESC, r.created_at DESC
        ";
        
        return $this->execQuery($query, $params);
    }
}
