-- Move all events and users from API key 2 to API key 1
-- This will make the data visible in the dashboard

BEGIN;

-- Update events
UPDATE event SET key = 1 WHERE key = 2;

-- Update accounts
UPDATE event_account SET key = 1 WHERE key = 2;

-- Update IPs
UPDATE event_ip SET key = 1 WHERE key = 2;

-- Update devices
UPDATE event_device SET key = 1 WHERE key = 2;

-- Update URLs
UPDATE event_url SET key = 1 WHERE key = 2;

-- Update emails
UPDATE event_email SET key = 1 WHERE key = 2;

-- Update domains
UPDATE event_domain SET key = 1 WHERE key = 2;

-- Update countries
UPDATE event_country SET key = 1 WHERE key = 2;

-- Update ISPs
UPDATE event_isp SET key = 1 WHERE key = 2;

-- Update sessions
UPDATE event_session SET key = 1 WHERE key = 2;

COMMIT;

-- Show summary
SELECT '✓ Data moved successfully!' AS status;
SELECT 'Events with key=1: ' || COUNT(*) FROM event WHERE key = 1;
SELECT 'Accounts with key=1: ' || COUNT(*) FROM event_account WHERE key = 1;
SELECT 'IPs with key=1: ' || COUNT(*) FROM event_ip WHERE key = 1;
