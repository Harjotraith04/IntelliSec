<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Attack Path Model
 */

namespace Models\Scanner;

class AttackPath extends \Models\BaseSql {
    protected $DB_TABLE_NAME = 'attack_paths';

    public function getAllAttackPaths(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                ap.*,
                st.name as target_name,
                st.target_value,
                COUNT(DISTINCT apv.vulnerability_id) as vulnerability_count
            FROM attack_paths ap
            JOIN scan_targets st ON ap.target_id = st.id
            LEFT JOIN attack_path_vulnerabilities apv ON ap.id = apv.attack_path_id
            WHERE st.key = :api_key
            GROUP BY ap.id, st.name, st.target_value
            ORDER BY 
                CASE ap.severity
                    WHEN \'critical\' THEN 1
                    WHEN \'high\' THEN 2
                    WHEN \'medium\' THEN 3
                    WHEN \'low\' THEN 4
                END,
                ap.exploitability_score DESC
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getAttackPathById(int $id, int $apiKey): array {
        $params = [
            ':id' => $id,
            ':api_key' => $apiKey
        ];
        
        $query = '
            SELECT 
                ap.*,
                st.name as target_name,
                st.target_value,
                st.target_type,
                st.description as target_description
            FROM attack_paths ap
            JOIN scan_targets st ON ap.target_id = st.id
            WHERE ap.id = :id AND st.key = :api_key
            LIMIT 1
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getAttackPathVulnerabilities(int $pathId): array {
        $params = [':path_id' => $pathId];
        
        $query = '
            SELECT 
                v.*,
                apv.step_order,
                apv.is_required
            FROM attack_path_vulnerabilities apv
            JOIN vulnerabilities v ON apv.vulnerability_id = v.id
            WHERE apv.attack_path_id = :path_id
            ORDER BY apv.step_order ASC
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getAttackPathStatistics(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                COUNT(*) as total_paths,
                COUNT(CASE WHEN ap.severity = \'critical\' THEN 1 END) as critical_paths,
                COUNT(CASE WHEN ap.severity = \'high\' THEN 1 END) as high_paths,
                AVG(ap.exploitability_score) as avg_exploitability,
                AVG(ap.impact_score) as avg_impact,
                SUM(ap.total_vulnerabilities) as total_chained_vulns
            FROM attack_paths ap
            JOIN scan_targets st ON ap.target_id = st.id
            WHERE st.key = :api_key
        ';
        
        return $this->execQuery($query, $params);
    }
}
