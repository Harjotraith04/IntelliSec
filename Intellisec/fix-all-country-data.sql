-- Update all IPs with proper country codes based on IP ranges
-- This uses CIDR notation and IP range matching

-- USA IPs (64.0.0.0/8, 72.0.0.0/8)
UPDATE event_ip SET country = 238, checked = true 
WHERE key = 1 AND (
  ip << '64.0.0.0/8'::inet OR
  ip << '72.0.0.0/8'::inet OR
  ip << '8.8.8.0/24'::inet OR
  ip = '203.0.113.50'::inet
);

-- UK IPs (81.0.0.0/16, 90.0.0.0/16)
UPDATE event_ip SET country = 237, checked = true 
WHERE key = 1 AND (
  ip << '81.0.0.0/12'::inet OR
  ip << '90.0.0.0/12'::inet
);

-- France IPs (82.64.0.0/12, 195.154.0.0/16)
UPDATE event_ip SET country = 78, checked = true 
WHERE key = 1 AND (
  ip << '82.64.0.0/12'::inet OR
  ip << '195.154.0.0/16'::inet
);

-- Germany IPs (5.0.0.0/16, 31.0.0.0/16)
UPDATE event_ip SET country = 85, checked = true 
WHERE key = 1 AND (
  ip << '5.0.0.0/12'::inet OR
  ip << '31.0.0.0/12'::inet
);

-- Japan IPs (103.0.0.0/12, 126.224.0.0/16)
UPDATE event_ip SET country = 113, checked = true 
WHERE key = 1 AND (
  ip << '103.0.0.0/8'::inet OR
  ip << '126.224.0.0/16'::inet
);

-- Spain IPs (88.0.0.0/12)
UPDATE event_ip SET country = 203, checked = true 
WHERE key = 1 AND ip << '88.0.0.0/12'::inet;

-- Poland IPs (83.0.0.0/12)
UPDATE event_ip SET country = 177, checked = true 
WHERE key = 1 AND ip << '83.0.0.0/12'::inet;

-- Brazil IPs (177.0.0.0/8)
UPDATE event_ip SET country = 31, checked = true 
WHERE key = 1 AND ip << '177.0.0.0/8'::inet;

-- Netherlands IPs (85.0.0.0/12)
UPDATE event_ip SET country = 155, checked = true 
WHERE key = 1 AND ip << '85.0.0.0/12'::inet;

-- China IPs (202.0.0.0/8)
UPDATE event_ip SET country = 47, checked = true 
WHERE key = 1 AND ip << '202.0.0.0/8'::inet;

-- India IPs (49.0.0.0/8)
UPDATE event_ip SET country = 104, checked = true 
WHERE key = 1 AND ip << '49.0.0.0/8'::inet;

-- Ireland IPs (87.0.0.0/12)
UPDATE event_ip SET country = 108, checked = true 
WHERE key = 1 AND ip << '87.0.0.0/12'::inet;

-- Tor exit nodes (185.220.0.0/16) - Germany
UPDATE event_ip SET country = 85, checked = true, tor = true
WHERE key = 1 AND ip << '185.220.0.0/16'::inet;

-- Verify the updates
SELECT 
  c.iso,
  c.value as country_name,
  COUNT(DISTINCT ei.ip) as unique_ips,
  COUNT(e.id) as total_events
FROM event_ip ei
LEFT JOIN countries c ON ei.country = c.id
LEFT JOIN event e ON e.ip = ei.id
WHERE ei.key = 1
GROUP BY c.iso, c.value
ORDER BY total_events DESC;
