-- Manually create event_country records for all countries with IPs
-- This ensures they show up on the map

-- First, delete the old "Not Available" aggregations
DELETE FROM event_country WHERE key = 1 AND country = 0;

-- Insert new country records based on actual IPs
INSERT INTO event_country (key, country, total_visit, total_ip, total_account, lastseen, updated)
SELECT 
  1 as key,
  ei.country,
  COUNT(e.id) as total_visit,
  COUNT(DISTINCT ei.id) as total_ip,
  COUNT(DISTINCT ea.id) as total_account,
  MAX(e.time) as lastseen,
  NOW() as updated
FROM event_ip ei
JOIN event e ON e.ip = ei.id AND e.key = 1
LEFT JOIN event_account ea ON e.account = ea.id
WHERE ei.key = 1 AND ei.country != 0
GROUP BY ei.country
ON CONFLICT (country, key) DO UPDATE SET
  total_visit = EXCLUDED.total_visit,
  total_ip = EXCLUDED.total_ip,
  total_account = EXCLUDED.total_account,
  lastseen = EXCLUDED.lastseen,
  updated = EXCLUDED.updated;

-- Verify the results
SELECT 
  ec.id,
  c.iso,
  c.value as country_name,
  ec.total_visit,
  ec.total_ip,
  ec.total_account
FROM event_country ec
JOIN countries c ON ec.country = c.id
WHERE ec.key = 1
ORDER BY ec.total_visit DESC;
