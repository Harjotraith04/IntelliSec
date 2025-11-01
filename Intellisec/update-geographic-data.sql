-- Update geographic data for IPs based on the events we generated
-- This manually populates the country, city, and ISP data

-- USA IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'US' LIMIT 1),
  city = 'San Francisco',
  isp = (SELECT id FROM event_isp WHERE isp = 'Comcast Cable' LIMIT 1)
WHERE ip = '64.233.160.0' AND key = 1;

UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'US' LIMIT 1),
  city = 'New York',
  isp = (SELECT id FROM event_isp WHERE isp = 'Verizon' LIMIT 1)
WHERE ip = '40.114.177.156' AND key = 1;

-- UK IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'GB' LIMIT 1),
  city = 'London',
  isp = (SELECT id FROM event_isp WHERE isp = 'British Telecom' LIMIT 1)
WHERE ip = '81.2.69.142' AND key = 1;

-- France IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'FR' LIMIT 1),
  city = 'Paris',
  isp = (SELECT id FROM event_isp WHERE isp = 'Orange S.A.' LIMIT 1)
WHERE ip = '82.64.0.0' AND key = 1;

-- Germany IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'DE' LIMIT 1),
  city = 'Berlin',
  isp = (SELECT id FROM event_isp WHERE isp = 'Deutsche Telekom AG' LIMIT 1)
WHERE ip = '5.1.43.0' AND key = 1;

-- Japan IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'JP' LIMIT 1),
  city = 'Tokyo',
  isp = (SELECT id FROM event_isp WHERE isp = 'NTT Communications' LIMIT 1)
WHERE ip = '103.5.140.0' AND key = 1;

-- Spain IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'ES' LIMIT 1),
  city = 'Madrid',
  isp = (SELECT id FROM event_isp WHERE isp = 'Telefonica de España' LIMIT 1)
WHERE ip = '88.21.0.0' AND key = 1;

-- Poland IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'PL' LIMIT 1),
  city = 'Warsaw',
  isp = (SELECT id FROM event_isp WHERE isp = 'Orange Polska' LIMIT 1)
WHERE ip = '83.18.0.0' AND key = 1;

-- Brazil IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'BR' LIMIT 1),
  city = 'São Paulo',
  isp = (SELECT id FROM event_isp WHERE isp = 'Telefonica Brasil' LIMIT 1)
WHERE ip = '177.32.0.0' AND key = 1;

-- Netherlands IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'NL' LIMIT 1),
  city = 'Amsterdam',
  isp = (SELECT id FROM event_isp WHERE isp = 'KPN' LIMIT 1)
WHERE ip = '85.144.0.0' AND key = 1;

-- China IPs (high-risk country)
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'CN' LIMIT 1),
  city = 'Shanghai',
  isp = (SELECT id FROM event_isp WHERE isp = 'China Telecom' LIMIT 1)
WHERE ip = '202.96.0.0' AND key = 1;

-- India IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'IN' LIMIT 1),
  city = 'Mumbai',
  isp = (SELECT id FROM event_isp WHERE isp = 'Reliance Jio' LIMIT 1)
WHERE ip = '49.205.0.0' AND key = 1;

-- Ireland IPs
UPDATE event_ip SET 
  country = (SELECT id FROM event_country WHERE country = 'IE' LIMIT 1),
  city = 'Dublin',
  isp = (SELECT id FROM event_isp WHERE isp = 'Vodafone Ireland' LIMIT 1)
WHERE ip = '87.32.0.0' AND key = 1;

-- Show results
SELECT 
  ei.ip,
  ei.city,
  ec.country as country_code,
  ec.country_name,
  eisp.isp,
  COUNT(e.id) as event_count
FROM event_ip ei
LEFT JOIN event_country ec ON ei.country = ec.id
LEFT JOIN event_isp eisp ON ei.isp = eisp.id
LEFT JOIN event e ON e.ip = ei.id
WHERE ei.key = 1
GROUP BY ei.ip, ei.city, ec.country, ec.country_name, eisp.isp
ORDER BY event_count DESC;
