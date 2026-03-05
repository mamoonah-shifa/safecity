INSERT INTO
    lookup_districts (id, name, country_id, state_id)
VALUES
    (1, 'Peshawar Central', 1, 2);

UPDATE lookup_districts SET created_at=now(), updated_at=now(), status='active';
UPDATE lookup_districts t, lookup_countries s SET t.country_id_name=s.name WHERE t.country_id=s.id;
UPDATE lookup_districts t, lookup_states s SET t.state_id_name=s.name WHERE t.state_id=s.id;