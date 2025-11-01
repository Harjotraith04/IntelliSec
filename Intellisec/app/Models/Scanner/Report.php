<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Report Model
 */

namespace Models\Scanner;

class Report extends \Models\BaseSql {
    protected $DB_TABLE_NAME = 'scan_reports';

    public function getAllReports(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                sr.*,
                s.scan_name,
                st.name as target_name
            FROM scan_reports sr
            JOIN scans s ON sr.scan_id = s.id
            JOIN scan_targets st ON s.target_id = st.id
            WHERE st.key = :api_key
            ORDER BY sr.generated_at DESC
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getReportById(int $id, int $apiKey): array {
        $params = [
            ':id' => $id,
            ':api_key' => $apiKey
        ];
        
        $query = '
            SELECT 
                sr.*,
                s.scan_name,
                s.scan_type,
                st.name as target_name,
                st.target_value
            FROM scan_reports sr
            JOIN scans s ON sr.scan_id = s.id
            JOIN scan_targets st ON s.target_id = st.id
            WHERE sr.id = :id AND st.key = :api_key
            LIMIT 1
        ';
        
        return $this->execQuery($query, $params);
    }

    public function getReportStatistics(int $apiKey): array {
        $params = [':api_key' => $apiKey];
        
        $query = '
            SELECT 
                COUNT(*) as total_reports,
                COUNT(CASE WHEN sr.report_type = \'executive\' THEN 1 END) as executive_reports,
                COUNT(CASE WHEN sr.report_type = \'technical\' THEN 1 END) as technical_reports,
                COUNT(CASE WHEN sr.format = \'pdf\' THEN 1 END) as pdf_reports,
                COUNT(CASE WHEN sr.format = \'html\' THEN 1 END) as html_reports
            FROM scan_reports sr
            JOIN scans s ON sr.scan_id = s.id
            JOIN scan_targets st ON s.target_id = st.id
            WHERE st.key = :api_key
        ';
        
        return $this->execQuery($query, $params);
    }

    public function generateReport(array $data): int {
        $scanId = $data['scan_id'];
        $reportType = $data['report_type'];
        $format = $data['format'];
        
        // Get scan and vulnerability data
        $summary = $this->generateReportSummary($scanId);
        
        $this->scan_id = $scanId;
        $this->report_type = $reportType;
        $this->format = $format;
        $this->title = $this->generateReportTitle($reportType, $scanId);
        $this->summary = json_encode($summary);
        $this->generated_by = $data['generated_by'] ?? null;
        $this->file_path = '/reports/scan_' . $scanId . '_' . time() . '.' . $format;
        
        $this->save();
        return $this->id;
    }

    private function generateReportSummary(int $scanId): array {
        $params = [':scan_id' => $scanId];
        
        $query = '
            SELECT 
                COUNT(*) as total_vulnerabilities,
                COUNT(CASE WHEN severity = \'critical\' THEN 1 END) as critical,
                COUNT(CASE WHEN severity = \'high\' THEN 1 END) as high,
                COUNT(CASE WHEN severity = \'medium\' THEN 1 END) as medium,
                COUNT(CASE WHEN severity = \'low\' THEN 1 END) as low,
                COUNT(CASE WHEN has_public_exploit = TRUE THEN 1 END) as exploitable,
                AVG(cvss_score) as avg_cvss
            FROM vulnerabilities
            WHERE scan_id = :scan_id
        ';
        
        $result = $this->execQuery($query, $params);
        return $result[0] ?? [];
    }

    private function generateReportTitle(string $type, int $scanId): string {
        $titles = [
            'executive' => 'Executive Security Summary',
            'technical' => 'Technical Security Report',
            'compliance' => 'Compliance Assessment Report',
            'detailed' => 'Detailed Vulnerability Report'
        ];
        
        return ($titles[$type] ?? 'Security Report') . ' - Scan #' . $scanId;
    }
}
