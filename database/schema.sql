CREATE DATABASE IF NOT EXISTS mykomuniti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mykomuniti;

CREATE TABLE roles (
 role_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 role_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
 user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 role_id INT UNSIGNED NOT NULL,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 address VARCHAR(255),
 phone_no VARCHAR(20),
 FOREIGN KEY(role_id) REFERENCES roles(role_id)
) ENGINE=InnoDB;

CREATE TABLE hazard_categories (
 category_id INT AUTO_INCREMENT PRIMARY KEY,
 category_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE report_statuses (
 status_id INT AUTO_INCREMENT PRIMARY KEY,
 status_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE hazard_reports (
 report_id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 category_id INT NOT NULL,
 status_id INT NOT NULL,
 description TEXT NOT NULL,
 location VARCHAR(255) NOT NULL,
 severity VARCHAR(20) NOT NULL DEFAULT 'Medium' CHECK(severity IN ('Low','Medium','High')),
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 resolved_at DATETIME NULL,
 FOREIGN KEY(user_id) REFERENCES users(user_id),
 FOREIGN KEY(category_id) REFERENCES hazard_categories(category_id),
 FOREIGN KEY(status_id) REFERENCES report_statuses(status_id),
 INDEX resident_reports(user_id, created_at),
 INDEX duplicate_lookup(category_id,location,status_id)
) ENGINE=InnoDB;

CREATE TABLE report_photos (
 photo_id INT AUTO_INCREMENT PRIMARY KEY,
 report_id INT NOT NULL,
 file_path VARCHAR(255) NOT NULL,
 FOREIGN KEY(report_id) REFERENCES hazard_reports(report_id)
) ENGINE=InnoDB;

CREATE TABLE report_actions (
 action_id INT AUTO_INCREMENT PRIMARY KEY,
 report_id INT NOT NULL,
 admin_id INT UNSIGNED NOT NULL,
 action_note TEXT NOT NULL,
 action_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(report_id) REFERENCES hazard_reports(report_id),
 FOREIGN KEY(admin_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

CREATE TABLE report_status_history (
 history_id INT AUTO_INCREMENT PRIMARY KEY,
 report_id INT NOT NULL,
 status_id INT NOT NULL,
 changed_by_user_id INT UNSIGNED NOT NULL,
 changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(report_id) REFERENCES hazard_reports(report_id),
 FOREIGN KEY(status_id) REFERENCES report_statuses(status_id),
 FOREIGN KEY(changed_by_user_id) REFERENCES users(user_id)
) ENGINE=InnoDB;
