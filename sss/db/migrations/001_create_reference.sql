-- db/migrations/001_create_reference.sql
CREATE DATABASE IF NOT EXISTS sss
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE sss;

CREATE TABLE IF NOT EXISTS visitor_types (
  visitor_type_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name ENUM('NORMAL','REGULAR','VENDOR') NOT NULL,
  description VARCHAR(100) NULL,
  UNIQUE KEY uq_visitor_types_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS buildings (
  building_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  address_line1 VARCHAR(150) NULL,
  address_line2 VARCHAR(150) NULL,
  city VARCHAR(60) NULL,
  state VARCHAR(60) NULL,
  pincode VARCHAR(10) NULL,
  total_floors INT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS residents (
  resident_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NULL,
  phone VARCHAR(15) NOT NULL,
  email VARCHAR(100) NULL,
  is_owner TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('ACTIVE','MOVED_OUT') NOT NULL DEFAULT 'ACTIVE',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_residents_phone (phone),
  KEY idx_residents_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO visitor_types (name, description)
VALUES ('NORMAL','One-time visitor'), ('REGULAR','Recurring house help'), ('VENDOR','Service/vendor')
ON DUPLICATE KEY UPDATE description = VALUES(description);
