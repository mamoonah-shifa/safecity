INSERT INTO `cameras` (
    `reference_camera_id`, `name`, `location_id`, `location_id_name`,
    `state_id`, `state_id_name`, `district_id`, `district_id_name`,
    `city_id`, `city_id_name`, `area_id`, `area_id_name`, `status`,
    `created_at`, `updated_at`
) VALUES
('CAM-001', 'Main Gate Cam', 1, 'Main Gate', 1, 'Punjab', 101, 'Lahore', 1001, 'Lahore City', 2001, 'DHA Phase 1', 'active', NOW(), NOW()),
('CAM-002', 'Parking Lot Cam', 2, 'Parking Area', 1, 'Punjab', 102, 'Multan', 1002, 'Multan City', 2002, 'Cantt Area', 'inactive', NOW(), NOW());