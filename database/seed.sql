USE mykomuniti;
INSERT IGNORE INTO roles(role_name) VALUES ('RESIDENT'),('ADMIN');
INSERT IGNORE INTO hazard_categories(category_name) VALUES ('Flood'),('Drainage'),('Road damage'),('Fallen tree'),('Others');
INSERT IGNORE INTO report_statuses(status_name) VALUES
('Submitted (Pending)'),('Under Review'),('Verified'),('In Action'),('Resolved'),('Closed'),('Cancelled');
