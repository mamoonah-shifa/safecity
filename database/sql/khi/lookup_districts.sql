INSERT INTO
    lookup_districts (id, name, country_id, state_id)
VALUES
    (4, 'Hyderabad', 1, 1 ),
    (7, 'Karachi Central', 1, 1),
    (25, 'Karachi East', 1, 1),
    (26, 'Karachi South', 1, 1),
    (27, 'Karachi West', 1, 1);

UPDATE lookup_districts SET created_at=now(), updated_at=now(), status='active';
UPDATE lookup_districts t, lookup_countries s SET t.country_id_name=s.name WHERE t.country_id=s.id;
UPDATE lookup_districts t, lookup_states s SET t.state_id_name=s.name WHERE t.state_id=s.id;