<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Vulnerability Scanner - Scan Model
 */

namespace Models\Scanner;

class Scan extends \Models\BaseSql {
    protected $DB_TABLE_NAME = 'scans';

    public function getAllScans(int $apiKey, int $limit = 50, int $offset = 0): array {
        $params = [
            ':api_key' => $apiKey,
            ':limit' => $limit,
            ':offset' => $offset
        ];
        
        $query = '
            SELECT 
                s.*,
                st.name as target_name,
                st.target_value,
                st.target_type,
                COUNT(DISTINCT v.id) as vulnerabilities_found,
                COUNT(DISTINCT CASE WHEN v.severity = \'critical\' THEN v.id END) as critical_count,
                COUNT(DISTINCT CASE WHEN v.severity = \'high\' THEN v.id END) as high_count
            FROM scans s
            JOIN scan_targets st ON s.target_id = st.id
            LEFT JOIN vulnerabilities v ON s.id = v.scan_id
            WHERE s.key = :api_key
            GROUP BY s.id, st.name, st.target_value, st.target_type
            ORDER BY s.created_at DESC
            LIMIT :limit OFFSET :offset
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getScanById(int $id, int $apiKey): array {
        $params = [
            ':id' => $id,
            ':api_key' => $apiKey
        ];
        
        $query = '
            SELECT 
                s.*,
                st.name as target_name,
                st.target_value,
                st.target_type,
                st.description as target_description
            FROM scans s
            JOIN scan_targets st ON s.target_id = st.id
            WHERE s.id = :id AND s.key = :api_key
            LIMIT 1
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getScanResults(int $scanId, int $apiKey): array {
        $params = [
            ':scan_id' => $scanId,
            ':api_key' => $apiKey
        ];
        
        $query = '
            SELECT 
                sr.*,
                st.name as tool_name,
                st.display_name as tool_display_name,
                st.version as tool_version
            FROM scan_results sr
            JOIN scanner_tools st ON sr.tool_id = st.id
            JOIN scans s ON sr.scan_id = s.id
            WHERE sr.scan_id = :scan_id AND s.key = :api_key
            ORDER BY sr.executed_at DESC
        ';
        
        return $this->execQuery($query, $params);
    }

    public function createScan(array $data): int {
        $this->key = $data['key'];
        $this->target_id = $data['target_id'];
        $this->scan_name = $data['scan_name'];
        $this->scan_type = $data['scan_type'] ?? 'full';
        $this->status = 'pending';
        $this->progress = 0;
        $this->created_by = $data['created_by'] ?? null;
        $this->scan_config = json_encode($data['scan_config'] ?? []);
        
        $this->save();
        return $this->id;
    }

    public function updateScanStatus(int $id, string $status, int $progress = null): bool {
        $params = [
            ':id' => $id,
            ':status' => $status,
            ':progress' => $progress
        ];
        
        $query = 'UPDATE scans SET status = :status';
        
        if ($progress !== null) {
            $query .= ', progress = :progress';
        }
        
        if ($status === 'running' && $progress === 0) {
            $query .= ', started_at = CURRENT_TIMESTAMP';
        }
        
        if ($status === 'completed' || $status === 'failed') {
            $query .= ', completed_at = CURRENT_TIMESTAMP, progress = 100';
        }
        
        $query .= ' WHERE id = :id';
        
        $this->execQuery($query, $params);
        return true;
    }

    public function getActiveScans(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                s.*,
                st.name as target_name,
                st.target_value
            FROM scans s
            JOIN scan_targets st ON s.target_id = st.id
            WHERE s.key = :api_key 
            AND s.status IN (\'pending\', \'queued\', \'running\')
            ORDER BY s.created_at ASC
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getScanStatistics(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                COUNT(*) as total_scans,
                COUNT(CASE WHEN status = \'completed\' THEN 1 END) as completed_scans,
                COUNT(CASE WHEN status = \'running\' THEN 1 END) as running_scans,
                COUNT(CASE WHEN status = \'failed\' THEN 1 END) as failed_scans,
                COUNT(CASE WHEN status = \'pending\' THEN 1 END) as pending_scans,
                AVG(CASE WHEN completed_at IS NOT NULL AND started_at IS NOT NULL 
                    THEN EXTRACT(EPOCH FROM (completed_at - started_at))/60 END) as avg_duration_minutes
            FROM scans
            WHERE key = :api_key
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getRecentScans(int $apiKey, int $limit = 10): array {
        $params = [
            ':api_key' => $apiKey,
            ':limit' => $limit
        ];
        
        $query = '
            SELECT 
                s.id,
                s.scan_name,
                s.status,
                s.progress,
                s.started_at,
                s.completed_at,
                st.name as target_name,
                st.target_value,
                COUNT(v.id) as vulnerabilities_found
            FROM scans s
            JOIN scan_targets st ON s.target_id = st.id
            LEFT JOIN vulnerabilities v ON s.id = v.scan_id
            WHERE s.key = :api_key
            GROUP BY s.id, st.name, st.target_value
            ORDER BY s.created_at DESC
            LIMIT :limit
        ';
        
        return $this->execQuery($query, $params);
    }

    public function cancelScan(int $id, int $apiKey): bool {
        $params = [
            ':id' => $id,
            ':api_key' => $apiKey
        ];
        
        $query = '
            UPDATE scans 
            SET status = \'cancelled\', 
                completed_at = CURRENT_TIMESTAMP,
                error_message = \'Scan cancelled by user\'
            WHERE id = :id AND key = :api_key AND status IN (\'pending\', \'queued\', \'running\')
        ';
        
        $this->execQuery($query, $params);
        return true;
    }

    public function deleteScan(int $id, int $apiKey): bool {
        $params = [
            ':id' => $id,
            ':api_key' => $apiKey
        ];
        
        $query = 'DELETE FROM scans WHERE id = :id AND key = :api_key';
        $this->execQuery($query, $params);
        
        return true;
    }
}
