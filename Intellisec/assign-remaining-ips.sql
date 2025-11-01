-- Assign remaining IPs to countries to fill the world map

-- 1.1.1.1 - Cloudflare (assign to USA)
UPDATE event_ip SET country = 238, checked = true WHERE ip = '1.1.1.1' AND key = 1;

-- 31.16.147.230 - Germany
UPDATE event_ip SET country = 85, checked = true WHERE ip = '31.16.147.230' AND key = 1;

-- 83.19.200.50, 83.19.200.51 - Poland
UPDATE event_ip SET country = 177, checked = true WHERE ip IN ('83.19.200.50', '83.19.200.51') AND key = 1;

-- 87.32.23.156 - Ireland
UPDATE event_ip SET country = 108, checked = true WHERE ip = '87.32.23.156' AND key = 1;

-- 88.27.225.18 - Spain
UPDATE event_ip SET country = 203, checked = true WHERE ip = '88.27.225.18' AND key = 1;

-- 90.45.80.123, 90.45.80.124 - UK
UPDATE event_ip SET country = 237, checked = true WHERE ip IN ('90.45.80.123', '90.45.80.124') AND key = 1;

-- 117.97.72.50 - India
UPDATE event_ip SET country = 104, checked = true WHERE ip = '117.97.72.50' AND key = 1;

-- Now update event_country aggregations again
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

-- Final verification with country names
SELECT 
  c.iso,
  c.value as country_name,
  ec.total_visit,
  ec.total_ip,
  ec.total_account
FROM event_country ec
JOIN countries c ON ec.country = c.id
WHERE ec.key = 1
ORDER BY ec.total_visit DESC;
