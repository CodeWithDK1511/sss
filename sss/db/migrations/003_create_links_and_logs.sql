-- db/migrations/003_create_links_and_logs.sql
USE sss;

CREATE TABLE IF NOT EXISTS flat_residents (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  flat_id INT UNSIGNED NOT NULL,
  resident_id INT UNSIGNED NOT NULL,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  KEY idx_fr_flat (flat_id),
  KEY idx_fr_resident (resident_id),
  CONSTRAINT fk_fr_flat
    FOREIGN KEY (flat_id) REFERENCES flats(flat_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_fr_resident
    FOREIGN KEY (resident_id) REFERENCES residents(resident_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS visits (
  visit_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_id INT UNSIGNED NOT NULL,
  flat_id INT UNSIGNED NOT NULL,
  purpose VARCHAR(150) NULL,
  request_status ENUM('PENDING','APPROVED','DENIED') NOT NULL DEFAULT 'PENDING',
  requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  approved_by_resident_id INT UNSIGNED NULL,
  approved_at DATETIME NULL,
  checkin_time DATETIME NULL,
  checkout_time DATETIME NULL,
  handled_by_supervisor_id INT UNSIGNED NULL,
  notes TEXT NULL,
  KEY idx_visits_visitor (visitor_id),
  KEY idx_visits_flat (flat_id),
  KEY idx_visits_status (request_status),
  KEY idx_visits_requested_at (requested_at),
  CONSTRAINT fk_visits_visitor
    FOREIGN KEY (visitor_id) REFERENCES visitors(visitor_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_visits_flat
    FOREIGN KEY (flat_id) REFERENCES flats(flat_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_visits_resident_approver
    FOREIGN KEY (approved_by_resident_id) REFERENCES residents(resident_id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_visits_supervisor_handler
    FOREIGN KEY (handled_by_supervisor_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
