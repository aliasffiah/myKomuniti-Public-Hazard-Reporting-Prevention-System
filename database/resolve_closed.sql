-- Existing installations only. Back up mykomuniti before running this once.
-- Keep the original history, action notes and resolution timestamps.
USE mykomuniti;
START TRANSACTION;
UPDATE hazard_reports AS r
JOIN report_statuses AS old_status ON old_status.status_id = r.status_id
JOIN report_statuses AS final_status ON final_status.status_name = 'Resolved'
SET r.status_id = final_status.status_id
WHERE old_status.status_name = 'Closed';
COMMIT;
