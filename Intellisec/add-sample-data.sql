-- Populate Sample Data for Tirreno
-- Run with: psql -U tirreno_user -d tirreno -f add-sample-data.sql

BEGIN;

-- First, let's insert some email domains
INSERT INTO event_email (key, email, total_visit, created, lastseen) VALUES
(1, 'john.doe@example.com', 45, '2025-09-15 10:30:00', '2025-10-15 14:20:00'),
(1, 'jane.smith@testmail.com', 67, '2025-09-20 11:00:00', '2025-10-15 15:10:00'),
(1, 'bob.j@suspicious.com', 120, '2025-10-01 09:15:00', '2025-10-15 16:30:00'),
(1, 'alice.w@gmail.com', 23, '2025-10-05 14:45:00', '2025-10-15 12:00:00'),
(1, 'charlie@shady.net', 250, '2025-10-10 08:00:00', '2025-10-15 17:45:00'),
(1, 'emma.davis@outlook.com', 15, '2025-10-12 16:20:00', '2025-10-15 10:30:00')
ON CONFLICT DO NOTHING;

-- Insert IP addresses
INSERT INTO event_ip (key, ip, total_visit, created, lastseen, latitude, longitude, country, city, isp, score) VALUES
(1, '8.8.8.8', 45, '2025-09-15 10:30:00', '2025-10-15 14:20:00', 37.7749, -122.4194, 'US', 'San Francisco', 'Google LLC', 25),
(1, '1.1.1.1', 82, '2025-09-20 11:00:00', '2025-10-15 15:10:00', 40.7128, -74.0060, 'US', 'New York', 'Cloudflare', 15),
(1, '185.220.101.1', 120, '2025-10-01 09:15:00', '2025-10-15 16:30:00', 51.5074, -0.1278, 'GB', 'London', 'Tor Exit Node', 95),
(1, '195.154.122.33', 23, '2025-10-05 14:45:00', '2025-10-15 12:00:00', 48.8566, 2.3522, 'FR', 'Paris', 'OVH SAS', 12),
(1, '103.21.244.0', 250, '2025-10-10 08:00:00', '2025-10-15 17:45:00', 31.2304, 121.4737, 'CN', 'Shanghai', 'Cloudflare', 92)
ON CONFLICT DO NOTHING;

-- Insert devices  
INSERT INTO event_device (key, ua, total_visit, created, lastseen, score) VALUES
(1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/91.0', 45, '2025-09-15 10:30:00', '2025-10-15 14:20:00', 25),
(1, 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X)', 67, '2025-09-20 11:00:00', '2025-10-15 15:10:00', 15),
(1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/89.0', 120, '2025-10-01 09:15:00', '2025-10-15 16:30:00', 90),
(1, 'Mozilla/5.0 (iPad; CPU OS 14_0 like Mac OS X)', 23, '2025-10-05 14:45:00', '2025-10-15 12:00:00', 12),
(1, 'Mozilla/5.0 (Linux; Android 10)', 250, '2025-10-10 08:00:00', '2025-10-15 17:45:00', 92),
(1, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Safari/14.0', 15, '2025-10-12 16:20:00', '2025-10-15 10:30:00', 8)
ON CONFLICT DO NOTHING;

-- Now insert user accounts (referencing the emails, IPs, and devices we just created)
INSERT INTO event_account (key, userid, firstname, lastname, created, lastseen, total_visit, score, lastemail, lastip, fraud, reviewed, score_recalculate) VALUES
(1, 'johndoe', 'John', 'Doe', '2025-09-15 10:30:00', '2025-10-15 14:20:00', 45, 25, 1, '8.8.8.8'::inet, false, false, false),
(1, 'janesmith', 'Jane', 'Smith', '2025-09-20 11:00:00', '2025-10-15 15:10:00', 67, 15, 2, '1.1.1.1'::inet, false, false, false),
(1, 'bobjohnson', 'Bob', 'Johnson', '2025-10-01 09:15:00', '2025-10-15 16:30:00', 120, 78, 3, '185.220.101.1'::inet, true, true, false),
(1, 'alicew', 'Alice', 'Williams', '2025-10-05 14:45:00', '2025-10-15 12:00:00', 23, 12, 4, '195.154.122.33'::inet, false, false, false),
(1, 'charlieb', 'Charlie', 'Brown', '2025-10-10 08:00:00', '2025-10-15 17:45:00', 250, 92, 5, '103.21.244.0'::inet, true, true, false),
(1, 'emmad', 'Emma', 'Davis', '2025-10-12 16:20:00', '2025-10-15 10:30:00', 15, 8, 6, '1.1.1.1'::inet, false, false, false)
ON CONFLICT DO NOTHING;

-- Insert domains
INSERT INTO event_domain (key, domain, total_visit, created, lastseen, score, fraud, reviewed) VALUES
(1, 'example.com', 300, '2025-09-15 10:30:00', '2025-10-15 17:00:00', 35, false, false),
(1, 'gmail.com', 50, '2025-10-05 14:45:00', '2025-10-15 12:00:00', 5, false, false),
(1, 'suspicious.com', 120, '2025-10-01 09:15:00', '2025-10-15 16:30:00', 88, true, true),
(1, 'shady.net', 250, '2025-10-10 08:00:00', '2025-10-15 17:45:00', 95, true, true),
(1, 'outlook.com', 15, '2025-10-12 16:20:00', '2025-10-15 10:30:00', 8, false, false),
(1, 'testmail.com', 67, '2025-09-20 11:00:00', '2025-10-15 15:10:00', 10, false, false)
ON CONFLICT DO NOTHING;

-- Insert URLs (resources)
INSERT INTO event_url (key, url, total_visit, created, lastseen, score, fraud, reviewed) VALUES
(1, 'https://example.com/login', 50, '2025-09-15 10:00:00', '2025-10-15 14:00:00', 20, false, false),
(1, 'https://example.com/dashboard', 80, '2025-09-15 10:05:00', '2025-10-15 15:00:00', 15, false, false),
(1, 'https://example.com/profile', 45, '2025-09-20 11:00:00', '2025-10-15 13:00:00', 10, false, false),
(1, 'https://example.com/checkout', 65, '2025-10-01 09:30:00', '2025-10-15 16:00:00', 75, true, true),
(1, 'https://example.com/payment', 120, '2025-10-01 10:00:00', '2025-10-15 17:00:00', 85, true, true),
(1, 'https://example.com/home', 200, '2025-09-15 09:00:00', '2025-10-15 17:30:00', 12, false, false),
(1, 'https://example.com/about', 30, '2025-10-12 16:20:00', '2025-10-15 15:30:00', 8, false, false)
ON CONFLICT DO NOTHING;

-- Insert country data
INSERT INTO event_country (key, country, total_visit, created, lastseen) VALUES
(1, 'US', 150, '2025-09-15 10:30:00', '2025-10-15 15:10:00'),
(1, 'GB', 120, '2025-10-01 09:15:00', '2025-10-15 16:30:00'),
(1, 'FR', 23, '2025-10-05 14:45:00', '2025-10-15 12:00:00'),
(1, 'CN', 250, '2025-10-10 08:00:00', '2025-10-15 17:45:00'),
(1, 'AU', 15, '2025-10-12 16:20:00', '2025-10-15 10:30:00')
ON CONFLICT DO NOTHING;

-- Insert ISP data
INSERT INTO event_isp (key, isp, total_visit, created, lastseen) VALUES
(1, 'Google LLC', 45, '2025-09-15 10:30:00', '2025-10-15 14:20:00'),
(1, 'Cloudflare', 332, '2025-09-20 11:00:00', '2025-10-15 17:45:00'),
(1, 'Tor Exit Node', 120, '2025-10-01 09:15:00', '2025-10-15 16:30:00'),
(1, 'OVH SAS', 23, '2025-10-05 14:45:00', '2025-10-15 12:00:00')
ON CONFLICT DO NOTHING;

-- Add logbook entries
INSERT INTO dshb_logbook (key, log, created) VALUES
(1, 'High risk user detected: Multiple failed payment attempts from Tor exit node (185.220.101.1)', '2025-10-15 12:20:00'),
(1, 'Unusual activity pattern: 250 events in 5 days from new account charlieb', '2025-10-15 14:30:00'),
(1, 'New user registration: john.doe@example.com from San Francisco', '2025-09-15 10:30:00'),
(1, 'Successful payment processed for jane.smith@testmail.com', '2025-10-14 11:00:00'),
(1, 'Fraudulent activity confirmed for bob.j@suspicious.com - Account flagged', '2025-10-15 16:30:00'),
(1, 'User alice.w@gmail.com accessed from Paris, France', '2025-10-05 14:45:00')
ON CONFLICT DO NOTHING;

COMMIT;

-- Show summary
SELECT 'Sample data inserted successfully!' AS status;
SELECT 'Users created: ' || COUNT(*) FROM event_account WHERE key = 1;
SELECT 'IP addresses: ' || COUNT(*) FROM event_ip WHERE key = 1;
SELECT 'Domains: ' || COUNT(*) FROM event_domain WHERE key = 1;
SELECT 'URLs: ' || COUNT(*) FROM event_url WHERE key = 1;
SELECT 'Countries: ' || COUNT(*) FROM event_country WHERE key = 1;
