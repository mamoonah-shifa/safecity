-- database/sql/user_roles.sql
INSERT INTO
    `roles` (
        `id`,
        `name`,
        `icon_id`,
        `icon_path`,
        `is_active`,
        `feature_ids`,
        `feature_ids_name`,
        `can_view_as_po`,
        `violation_ids`,
        `violation_ids_name`
    )
VALUES
    (
        1,
        'Super Admin',
        7,
        'icon/PO_COMMAND_CENTER.png',
        1,
        '[1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]',
        '[{\"feature_id\": 1, \"feature_name\": \"Dashboard\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 2, \"feature_name\": \"Violation\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 3, \"feature_name\": \"CRO\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 4, \"feature_name\": \"Challan List\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 5, \"feature_name\": \"Vehicle Verification\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 6, \"feature_name\": \"Setting\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 7, \"feature_name\": \"Wallboard\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 8, \"feature_name\": \"GIS Wallboard\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 9, \"feature_name\": \"User\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 10, \"feature_name\": \"Violation Type\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 11, \"feature_name\": \"Area\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 12, \"feature_name\": \"Location\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 13, \"feature_name\": \"Camera\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 14, \"feature_name\": \"Role Management\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}, {\"feature_id\": 15, \"feature_name\": \"User Role\", \"operation_ids\": [1,2,3,4], \"operation_ids_name\": [{\"id\":1,\"name\":\"View\"},{\"id\":2,\"name\":\"Create\"},{\"id\":3,\"name\":\"Edit\"},{\"id\":4,\"name\":\"Delete\"}]}]',
        1,
        '[13,12,11,4,10,6,5,21,9,24,23,22,3,1,17,28,27,20,19,18,26,25,29]',
        '[{\"subcategories\":[{\"id\":4,\"name\":\"Stolen\"},{\"id\":11,\"name\":\"Snatched\"},{\"id\":12,\"name\":\"Burnt\"},{\"id\":13,\"name\":\"Wanted\"}],\"violation_category_id\":1,\"violation_category_name\":\"AVLC\"}, {\"subcategories\":[{\"id\":5,\"name\":\"Made Mismatched\"},{\"id\":6,\"name\":\"Color Mismatched\"},{\"id\":10,\"name\":\"Type Mismatched\"}],\"violation_category_id\":2,\"violation_category_name\":\"Excise\"}, {\"subcategories\":[{\"id\":9,\"name\":\"Government Arming\"},{\"id\":21,\"name\":\"General Arming\"}],\"violation_category_id\":3,\"violation_category_name\":\"ANPR Arming\"}, {\"subcategories\":[{\"id\":24,\"name\":\"Not in DB (Provincial Mismatch)\"},{\"id\":23,\"name\":\"Without Numplate\"},{\"id\":22,\"name\":\"AFR/APL\"},{\"id\":3,\"name\":\"Undetected/Mismatch Plate\"}],\"violation_category_id\":4,\"violation_category_name\":\"Unknown\"}, {\"subcategories\":[{\"id\":1,\"name\":\"CRO Listing\"}],\"violation_category_id\":5,\"violation_category_name\":\"Sindh CRO\"}, {\"subcategories\":[{\"id\":17,\"name\":\"General Arming\"}],\"violation_category_id\":6,\"violation_category_name\":\"FR Arming\"}, {\"subcategories\":[{\"id\":28,\"name\":\"ACLC listing\"}],\"violation_category_id\":7,\"violation_category_name\":\"ACLC Listing\"}, {\"subcategories\":[{\"id\":27,\"name\":\"CRO 17-1-25\"},{\"id\":18,\"name\":\"CTD Redbook\"},{\"id\":20,\"name\":\"CTD Graybook\"},{\"id\":19,\"name\":\"CTD Blackbook\"}],\"violation_category_id\":8,\"violation_category_name\":\"CTD\"}, {\"subcategories\":[{\"id\":25,\"name\":\"Social Media\"},{\"id\":26,\"name\":\"Baclochistan CTD\"}],\"violation_category_id\":9,\"violation_category_name\":\"Balochistan Listing\"}, {\"subcategories\":[{\"id\":29,\"name\":\"Excise/AVLC service down\"}],\"violation_category_id\":10,\"violation_category_name\":\"Service Down Alerts\"}]'
    ),
    (
        2,
        'PO Paddle',
        1,
        'icon/PO_PADDLE.png',
        1,
        '[]',
        '[]',
        1,
        '[13,12,11,4,10,6,5,21,9,24,23,22,3,1,17]',
        '[{\"violation_category_id\":1,\"violation_category_name\":\"AVLC\",\"subcategories\":[{\"id\":11,\"name\":\"Snatched\"},{\"id\":13,\"name\":\"Wanted\"},{\"id\":4,\"name\":\"Stolen\"},{\"id\":12,\"name\":\"Burnt\"}]},{\"violation_category_id\":2,\"violation_category_name\":\"Excise\",\"subcategories\":[{\"id\":5,\"name\":\"Made Mismatched\"},{\"id\":6,\"name\":\"Color Mismatched\"},{\"id\":10,\"name\":\"Type Mismatched\"}]},{\"violation_category_id\":3,\"violation_category_name\":\"Arming\",\"subcategories\":[{\"id\":9,\"name\":\"Government Arming\"},{\"id\":21,\"name\":\"General Arming\"}]},{\"violation_category_id\":4,\"violation_category_name\":\"Unknown\",\"subcategories\":[{\"id\":22,\"name\":\"AFR\\/APL\"},{\"id\":23,\"name\":\"Without Numplate\"},{\"id\":24,\"name\":\"Not in DB (Provincial Mismatch)\"},{\"id\":3,\"name\":\"Undetected\\/Mismatch Plate\"}]},{\"violation_category_id\":5,\"violation_category_name\":\"CRO Arming\",\"subcategories\":[{\"id\":1,\"name\":\"CRO Listing\"}]},{\"violation_category_id\":6,\"violation_category_name\":\"FR Arming\",\"subcategories\":[{\"id\":17,\"name\":\"General Arming\"}]}]'
    );