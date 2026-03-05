INSERT INTO
    lookup_countries (id, code_alpha2, name, code_num)
VALUES (1, 'PK', 'Pakistan', '92');

UPDATE lookup_countries SET created_at=now(), updated_at=now(), status='active';
