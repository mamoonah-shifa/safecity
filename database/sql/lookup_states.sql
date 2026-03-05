INSERT INTO
    lookup_states (id, name, abbreviation, country_id)
VALUES 
(1, 'Sindh', 'SD', 1),
(2, 'Khyber Pakhtunkhwa', 'KPK', 1);

UPDATE lookup_states SET created_at=now(), updated_at=now(), status='active';
UPDATE lookup_states s, lookup_countries cn SET s.country_id_name=cn.name WHERE s.country_id=cn.id; 
