INSERT INTO
    lookup_areas (id, name, district_id, city_id, latitude, longitude)
VALUES
    (1, 'Safora', 25, 7,'25.1071903', '67.237117'),
    (2, 'DHA', 25, 7,'25.1071903', '67.237117'),
    (3, 'Clifton', 25, 7,'25.1071903', '67.237117'),
    (4, 'Kharadar', 25, 7,'25.1071903', '67.237117');

UPDATE lookup_areas SET created_at=now(), updated_at=now(), status='active';
UPDATE lookup_areas t, lookup_districts s SET t.district_id_name=s.name WHERE t.district_id=s.id;
UPDATE lookup_areas t, lookup_cities s SET t.city_id_name=s.name WHERE t.city_id=s.id;