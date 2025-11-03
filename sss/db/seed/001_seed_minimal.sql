-- db/seed/001_seed_minimal.sql
USE sss;

INSERT INTO visitor_types (name, description)
VALUES ('NORMAL','One-time visitor'), ('REGULAR','Recurring house help'), ('VENDOR','Service/vendor')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO buildings (name, address_line1, city, state, pincode, total_floors, created_at)
VALUES ('A Block', 'Main Street 1', 'Hyderabad', 'Telangana', '500001', 10, NOW())
ON DUPLICATE KEY UPDATE address_line1 = VALUES(address_line1);

INSERT INTO flats (building_id, flat_number, floor, bedrooms, area_sqft, status, created_at)
SELECT b.building_id, '101', 1, 2, 950, 'VACANT', NOW()
FROM buildings b WHERE b.name = 'A Block'
ON DUPLICATE KEY UPDATE floor = VALUES(floor);

INSERT INTO residents (first_name, last_name, phone, email, is_owner, status, created_at)
VALUES ('Test','Resident','9999999999','resident@example.com',1,'ACTIVE',NOW())
ON DUPLICATE KEY UPDATE email = VALUES(email);

INSERT INTO flat_residents (flat_id, resident_id, is_primary, start_date)
SELECT f.flat_id, r.resident_id, 1, CURDATE()
FROM flats f
JOIN buildings b ON b.building_id = f.building_id AND b.name = 'A Block' AND f.flat_number = '101'
JOIN residents r ON r.phone = '9999999999'
WHERE NOT EXISTS (
  SELECT 1 FROM flat_residents fr WHERE fr.flat_id = f.flat_id AND fr.resident_id = r.resident_id
);
