-- Update IP addresses with proper country codes from the countries table
-- Based on the IPs used in ultimate-populator.php

-- USA IPs (country id = 238)
UPDATE event_ip SET country = 238, checked = true WHERE ip = '64.233.160.0' AND key = 1;
UPDATE event_ip SET country = 238, checked = true WHERE ip = '40.114.177.156' AND key = 1;

-- UK IPs (country id = 237)
UPDATE event_ip SET country = 237, checked = true WHERE ip = '81.2.69.142' AND key = 1;

-- France IPs (country id = 78)
UPDATE event_ip SET country = 78, checked = true WHERE ip = '82.64.0.0' AND key = 1;

-- Germany IPs (country id = 85)
UPDATE event_ip SET country = 85, checked = true WHERE ip = '5.1.43.0' AND key = 1;

-- Japan IPs (country id = 113)
UPDATE event_ip SET country = 113, checked = true WHERE ip = '103.5.140.0' AND key = 1;

-- Spain IPs (country id = 203)
UPDATE event_ip SET country = 203, checked = true WHERE ip = '88.21.0.0' AND key = 1;

-- Poland IPs (country id = 177)
UPDATE event_ip SET country = 177, checked = true WHERE ip = '83.18.0.0' AND key = 1;

-- Brazil IPs (country id = 31)
UPDATE event_ip SET country = 31, checked = true WHERE ip = '177.32.0.0' AND key = 1;

-- Netherlands IPs (country id = 155)
UPDATE event_ip SET country = 155, checked = true WHERE ip = '85.144.0.0' AND key = 1;

-- China IPs (country id = 47)
UPDATE event_ip SET country = 47, checked = true WHERE ip = '202.96.0.0' AND key = 1;

-- India IPs (country id = 104)
UPDATE event_ip SET country = 104, checked = true WHERE ip = '49.205.0.0' AND key = 1;

-- Ireland IPs (country id = 108)
UPDATE event_ip SET country = 108, checked = true WHERE ip = '87.32.0.0' AND key = 1;

-- Verify the updates
SELECT 
  ei.ip,
  ei.country as country_id,
  c.iso,
  c.value as country_name,
  COUNT(e.id) as event_count
FROM event_ip ei
LEFT JOIN countries c ON ei.country = c.id
LEFT JOIN event e ON e.ip = ei.id
WHERE ei.key = 1 AND ei.country != 0
GROUP BY ei.ip, ei.country, c.iso, c.value
ORDER BY event_count DESC;
