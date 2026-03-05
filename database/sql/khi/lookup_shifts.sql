INSERT INTO lookup_shifts (shift_start_time, shift_end_time, is_active, created_at, updated_at) VALUES
('06:00:00', '14:00:00', 1, NOW(), NOW()),
('14:00:00', '22:00:00', 1, NOW(), NOW()),
('22:00:00', '06:00:00', 1, NOW(), NOW()),
('08:00:00', '16:00:00', 1, NOW(), NOW()),
('16:00:00', '00:00:00', 1, NOW(), NOW());