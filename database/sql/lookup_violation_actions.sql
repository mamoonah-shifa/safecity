INSERT INTO lookup_violation_actions 
(id, name, violation_detail, remark_mandatory, photo_mandatory)
VALUES 
(1, "Missed", "Vehicle was missed during operation", 0, 0),
(2, "Provincial Mismatch", "Number plate does not match registered province", 1, 1),
(3, "Misread", "Number plate was unclear or damaged", 1, 1),
(4, "Apprehended", "a warrant was issued but not been capture", 1, 1)