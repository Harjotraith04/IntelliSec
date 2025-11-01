<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Vulnerability Scanner - Scan Target Model
 */

namespace Models\Scanner;

class Target extends \Models\BaseSql {
    protected $DB_TABLE_NAME = 'scan_targets';

    public function getAllTargets(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                st.*,
                COUNT(DISTINCT s.id) as total_scans,
                COUNT(DISTINCT v.id) as total_vulnerabilities,
                COUNT(DISTINCT CASE WHEN v.severity = \'critical\' THEN v.id END) as critical_count,
                COUNT(DISTINCT CASE WHEN v.severity = \'high\' THEN v.id END) as high_count,
                MAX(s.completed_at) as last_scan_date
            FROM scan_targets st
            LEFT JOIN scans s ON st.id = s.target_id AND s.status = \'completed\'
            LEFT JOIN vulnerabilities v ON st.id = v.target_id AND v.status IN (\'open\', \'confirmed\')
            WHERE st.key = :api_key
            GROUP BY st.id
            ORDER BY st.priority DESC, st.created_at DESC
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getTargetById(int $id, int $apiKey): array {
        $params = [
            ':id' => $id,
            ':api_key' => $apiKey
        ];
        
        $query = '
            SELECT st.* FROM scan_targets st
            WHERE st.id = :id AND st.key = :api_key
            LIMIT 1
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getTargetStatistics(int $targetId, int $apiKey): array {
        $params = [
            ':target_id' => $targetId,
            ':api_key' => $apiKey
        ];
        
        $query = '
            SELECT 
                COUNT(DISTINCT s.id) as total_scans,
                COUNT(DISTINCT CASE WHEN s.status = \'completed\' THEN s.id END) as completed_scans,
                COUNT(DISTINCT v.id) as total_vulnerabilities,
                COUNT(DISTINCT CASE WHEN v.severity = \'critical\' THEN v.id END) as critical_count,
                COUNT(DISTINCT CASE WHEN v.severity = \'high\' THEN v.id END) as high_count,
                COUNT(DISTINCT CASE WHEN v.severity = \'medium\' THEN v.id END) as medium_count,
                COUNT(DISTINCT CASE WHEN v.severity = \'low\' THEN v.id END) as low_count,
                AVG(v.cvss_score) as avg_cvss_score,
                MAX(v.cvss_score) as max_cvss_score,
                COUNT(DISTINCT CASE WHEN v.has_public_exploit = TRUE THEN v.id END) as exploitable_count
            FROM scan_targets st
            LEFT JOIN scans s ON st.id = s.target_id
            LEFT JOIN vulnerabilities v ON st.id = v.target_id AND v.status IN (\'open\', \'confirmed\')
            WHERE st.id = :target_id AND st.key = :api_key
            GROUP BY st.id
        ';
        
        return $this->execQuery($query, $params);
    }

    public function addTarget(array $data): int {
        $this->key = $data['key'];
        $this->target_type = $data['target_type'];
        $this->target_value = $data['target_value'];
        $this->name = $data['name'];
        $this->description = $data['description'] ?? '';
        $this->priority = $data['priority'] ?? 'medium';
        $this->is_active = $data['is_active'] ?? true;
        
        $this->save();
        return $this->id;
    }

    public function updateTarget(int $id, array $data): bool {
        $this->getTargetById($id, $data['key']);
        
        if ($this->loaded()) {
            $this->target_type = $data['target_type'] ?? $this->target_type;
            $this->target_value = $data['target_value'] ?? $this->target_value;
            $this->name = $data['name'] ?? $this->name;
            $this->description = $data['description'] ?? $this->description;
            $this->priority = $data['priority'] ?? $this->priority;
            $this->is_active = $data['is_active'] ?? $this->is_active;
            
            $this->save();
            return true;
        }
        
        return false;
    }

    public function deleteTarget(int $id, int $apiKey): bool {
        $params = [
            ':id' => $id,
            ':api_key' => $apiKey
        ];
        
        $query = 'DELETE FROM scan_targets WHERE id = :id AND key = :api_key';
        $this->execQuery($query, $params);
        
        return true;
    }

    public function getTargetsPrioritySummary(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                priority,
                COUNT(*) as count,
                COUNT(CASE WHEN is_active = TRUE THEN 1 END) as active_count
            FROM scan_targets
            WHERE key = :api_key
            GROUP BY priority
            ORDER BY 
                CASE priority
                    WHEN \'critical\' THEN 1
                    WHEN \'high\' THEN 2
                    WHEN \'medium\' THEN 3
                    WHEN \'low\' THEN 4
                END
        ';
        
        return $this->execQuery($query, $params);
    }
}
