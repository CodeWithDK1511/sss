-- db/migrations/004_create_staff_maintenance.sql
USE sss;

CREATE TABLE IF NOT EXISTS staff (
  staff_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  role VARCHAR(50) NOT NULL,
  phone VARCHAR(15) NULL,
  shift ENUM('MORNING','EVENING','NIGHT') NULL,
  joined_on DATE NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  KEY idx_staff_role (role),
  KEY idx_staff_shift (shift)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS maintenance (
  maintenance_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  flat_id INT UNSIGNED NOT NULL,
  bill_month DATE NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  is_due TINYINT(1) NOT NULL,
  due_date DATE NULL,
  paid_amount DECIMAL(10,2) NULL,
  payment_date DATE NULL,
  payment_mode ENUM('CASH','UPI','CARD','NETBANKING') NULL,
  reference_no VARCHAR(50) NULL,
  notes TEXT NULL,
  CONSTRAINT fk_maintenance_flat
    FOREIGN KEY (flat_id) REFERENCES flats(flat_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  UNIQUE KEY uq_maintenance_flat_month (flat_id, bill_month),
  KEY idx_maintenance_due (is_due),
  KEY idx_maintenance_payment_date (payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
