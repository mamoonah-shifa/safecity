INSERT INTO
    lookup_cities (id, name, country_id, state_id, district_id)
VALUES
    (4, 'Hyderabad', 1, 1, 4),
    (7, 'Karachi', 1, 1, 7);

UPDATE lookup_cities SET created_at=now(), updated_at=now(), status='active';
UPDATE lookup_cities t, lookup_countries s SET t.country_id_name=s.name WHERE t.country_id=s.id;
UPDATE lookup_cities t, lookup_states s SET t.state_id_name=s.name WHERE t.state_id=s.id;
UPDATE lookup_cities t, lookup_districts s SET t.district_id_name=s.name WHERE t.district_id=s.id;