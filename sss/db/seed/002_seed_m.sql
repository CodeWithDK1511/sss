-- db/seed/002_seed_users.sql
-- Create test users with password = "password"
USE sss;

INSERT INTO users (username, password_hash, role, resident_id, is_active, created_at)
VALUES
  ('admin',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN', NULL, 1, NOW()),
  ('super1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SUPERVISOR', NULL, 1, NOW()),
  ('res1',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'RESIDENT',
             (SELECT resident_id FROM residents WHERE phone = '9999999999' LIMIT 1), 1, NOW())
ON DUPLICATE KEY UPDATE
  role = VALUES(role),
  resident_id = VALUES(resident_id),
  is_active = 1;
