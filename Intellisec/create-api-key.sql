-- Populate Tirreno Database with Sample Data
-- Run this with: psql -U tirreno_user -d tirreno -f populate-sample-data.sql

BEGIN;

-- Create API Key for the user (ID 1 = harjots.raith@gmail.com)
INSERT INTO dshb_api (key, quote, creator, skip_enriching_attributes, retention_policy, skip_blacklist_sync, blacklist_threshold, review_queue_threshold)
VALUES ('abc123def456sample789key', 1000, 1, '[]'::jsonb, 0, true, -1, 33)
ON CONFLICT (key) DO NOTHING;

COMMIT;
