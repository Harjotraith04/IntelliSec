<?php

/**
 * IntelliSec ~ Advanced Security Analytics
 * Copyright (c) IntelliSec Technologies
 *
 * Threat Intelligence Model
 */

namespace Models\Scanner;

class ThreatIntelligence extends \Models\BaseSql {
    protected $DB_TABLE_NAME = 'threat_intelligence';

    public function getThreatsByCVE(string $cveId): array {
        $params = [':cve_id' => $cveId];
        
        $query = '
            SELECT * FROM threat_intelligence
            WHERE related_cves::text LIKE :cve_id
            AND is_active = TRUE
            ORDER BY published_at DESC
        ';
        
        $params[':cve_id'] = '%' . $cveId . '%';
        
        return $this->execQuery($query, $params);
    }

    public function getRecentThreats(int $limit = 20): array {
        $params = [':limit' => $limit];
        
        $query = '
            SELECT * FROM threat_intelligence
            WHERE is_active = TRUE
            ORDER BY published_at DESC, fetched_at DESC
            LIMIT :limit
        ';
        
        return $this->execQuery($query, $params);
    }
}
