-- db/migrations/002_create_core_entities.sql
USE sss;

CREATE TABLE IF NOT EXISTS flats (
  flat_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  building_id INT UNSIGNED NOT NULL,
  flat_number VARCHAR(20) NOT NULL,
  floor INT NULL,
  bedrooms INT NULL,
  area_sqft INT NULL,
  status ENUM('OCCUPIED','VACANT','UNDER_MAINTENANCE') NOT NULL DEFAULT 'VACANT',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_flats_building
    FOREIGN KEY (building_id) REFERENCES buildings(building_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  UNIQUE KEY uq_building_flat (building_id, flat_number),
  KEY idx_flats_building (building_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('ADMIN','SUPERVISOR','RESIDENT') NOT NULL,
  resident_id INT UNSIGNED NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login DATETIME NULL,
  UNIQUE KEY uq_users_username (username),
  KEY idx_users_role (role),
  KEY idx_users_resident (resident_id),
  CONSTRAINT fk_users_resident
    FOREIGN KEY (resident_id) REFERENCES residents(resident_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS visitors (
  visitor_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(15) NULL,
  id_proof_type VARCHAR(50) NULL,
  id_proof_no VARCHAR(50) NULL,
  visitor_type_id INT UNSIGNED NOT NULL,
  security_code VARCHAR(12) NULL,
  is_blocked TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_visitors_phone (phone),
  KEY idx_visitors_type (visitor_type_id),
  CONSTRAINT fk_visitors_type
    FOREIGN KEY (visitor_type_id) REFERENCES visitor_types(visitor_type_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
