DROP TRIGGER IF EXISTS trg_violations_vt_va_after_update;

CREATE TRIGGER trg_violations_vt_va_after_update
AFTER UPDATE ON violations
FOR EACH ROW
BEGIN
    DECLARE v_new LONGTEXT;
    DECLARE v_date DATE;
    DECLARE v_year INT;
    DECLARE v_month INT;
    DECLARE v_day INT;
    DECLARE v_hour INT;
    DECLARE v_start_datetime DATETIME;
    DECLARE v_end_datetime DATETIME;
    DECLARE v_loc_id INT;
    DECLARE v_loc_name VARCHAR(255);
    DECLARE v_list LONGTEXT;

    IF NEW.latest_action_id IS NOT NULL
       AND (OLD.latest_action_id IS NULL OR OLD.latest_action_id <> NEW.latest_action_id)
       AND NEW.created_at IS NOT NULL
       AND NEW.violation_ids IS NOT NULL
       AND JSON_VALID(NEW.violation_ids) THEN

        SET v_new            = NEW.violation_ids;
        SET v_date           = DATE(NEW.created_at);
        SET v_year           = YEAR(NEW.created_at);
        SET v_month          = MONTH(NEW.created_at);
        SET v_day            = DAY(NEW.created_at);
        SET v_hour           = HOUR(NEW.created_at);
        SET v_start_datetime = DATE_FORMAT(NEW.created_at, '%Y-%m-%d 00:00:00');
        SET v_end_datetime   = DATE_FORMAT(NEW.created_at, '%Y-%m-%d 23:59:59');
        SET v_loc_id         = NEW.location_id;
        SET v_loc_name       = NEW.location_id_name;

        SET v_list = CONCAT(',', REPLACE(REPLACE(v_new,'[',''),']',''), ',');

        INSERT IGNORE INTO rpt_location_hourly_summeries
            (`date`, `year`, `month`, `day`, `hour`, location_id, location_id_name,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        VALUES
            (v_date, v_year, v_month, v_day, v_hour, v_loc_id, v_loc_name,
             (LOCATE(',1,',  v_list) > 0), (LOCATE(',2,',  v_list) > 0), (LOCATE(',3,',  v_list) > 0),
             (LOCATE(',4,',  v_list) > 0), (LOCATE(',5,',  v_list) > 0), (LOCATE(',6,',  v_list) > 0),
             (LOCATE(',7,',  v_list) > 0), (LOCATE(',8,',  v_list) > 0), (LOCATE(',9,',  v_list) > 0),
             (LOCATE(',10,', v_list) > 0), (LOCATE(',11,', v_list) > 0), (LOCATE(',12,', v_list) > 0),
             (LOCATE(',13,', v_list) > 0), (LOCATE(',14,', v_list) > 0), (LOCATE(',15,', v_list) > 0),
             (LOCATE(',16,', v_list) > 0), (LOCATE(',17,', v_list) > 0), (LOCATE(',18,', v_list) > 0),
             (LOCATE(',19,', v_list) > 0), (LOCATE(',20,', v_list) > 0), (LOCATE(',21,', v_list) > 0),
             (LOCATE(',22,', v_list) > 0), (LOCATE(',23,', v_list) > 0), (LOCATE(',24,', v_list) > 0),
             (LOCATE(',25,', v_list) > 0), (LOCATE(',26,', v_list) > 0), (LOCATE(',27,', v_list) > 0),
             (LOCATE(',28,', v_list) > 0), (LOCATE(',29,', v_list) > 0), (LOCATE(',30,', v_list) > 0))
        ON DUPLICATE KEY UPDATE
             vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
             vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
             vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
             vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
             vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
             vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
             vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
             vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
             vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
             vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
             vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
             vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
             vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
             vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
             vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
             vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
             vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
             vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
             vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
             vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
             vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
             vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
             vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
             vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
             vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
             vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
             vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
             vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
             vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
             vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

        INSERT IGNORE INTO rpt_location_daily_summeries
            (`date`, `year`, `month`, `day`, location_id, location_id_name,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        SELECT
            v_date, v_year, v_month, v_day, v_loc_id, v_loc_name,
            SUM(vt_va_count_1), SUM(vt_va_count_2), SUM(vt_va_count_3), SUM(vt_va_count_4), SUM(vt_va_count_5),
            SUM(vt_va_count_6), SUM(vt_va_count_7), SUM(vt_va_count_8), SUM(vt_va_count_9), SUM(vt_va_count_10),
            SUM(vt_va_count_11), SUM(vt_va_count_12), SUM(vt_va_count_13), SUM(vt_va_count_14), SUM(vt_va_count_15),
            SUM(vt_va_count_16), SUM(vt_va_count_17), SUM(vt_va_count_18), SUM(vt_va_count_19), SUM(vt_va_count_20),
            SUM(vt_va_count_21), SUM(vt_va_count_22), SUM(vt_va_count_23), SUM(vt_va_count_24), SUM(vt_va_count_25),
            SUM(vt_va_count_26), SUM(vt_va_count_27), SUM(vt_va_count_28), SUM(vt_va_count_29), SUM(vt_va_count_30)
        FROM rpt_location_hourly_summeries
        WHERE location_id = v_loc_id AND `date` BETWEEN v_start_datetime AND v_end_datetime
        ON DUPLICATE KEY UPDATE
            vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
            vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
            vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
            vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
            vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
            vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
            vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
            vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
            vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
            vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
            vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
            vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
            vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
            vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
            vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
            vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
            vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
            vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
            vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
            vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
            vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
            vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
            vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
            vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
            vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
            vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
            vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
            vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
            vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
            vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

        INSERT IGNORE INTO rpt_location_monthly_summeries
            (`year`, `month`, location_id, location_id_name,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        SELECT
            v_year, v_month, v_loc_id, v_loc_name,
            SUM(vt_va_count_1), SUM(vt_va_count_2), SUM(vt_va_count_3), SUM(vt_va_count_4), SUM(vt_va_count_5),
            SUM(vt_va_count_6), SUM(vt_va_count_7), SUM(vt_va_count_8), SUM(vt_va_count_9), SUM(vt_va_count_10),
            SUM(vt_va_count_11), SUM(vt_va_count_12), SUM(vt_va_count_13), SUM(vt_va_count_14), SUM(vt_va_count_15),
            SUM(vt_va_count_16), SUM(vt_va_count_17), SUM(vt_va_count_18), SUM(vt_va_count_19), SUM(vt_va_count_20),
            SUM(vt_va_count_21), SUM(vt_va_count_22), SUM(vt_va_count_23), SUM(vt_va_count_24), SUM(vt_va_count_25),
            SUM(vt_va_count_26), SUM(vt_va_count_27), SUM(vt_va_count_28), SUM(vt_va_count_29), SUM(vt_va_count_30)
        FROM rpt_location_hourly_summeries
        WHERE location_id = v_loc_id AND `date` BETWEEN v_start_datetime AND v_end_datetime
        ON DUPLICATE KEY UPDATE
            vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
            vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
            vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
            vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
            vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
            vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
            vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
            vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
            vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
            vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
            vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
            vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
            vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
            vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
            vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
            vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
            vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
            vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
            vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
            vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
            vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
            vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
            vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
            vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
            vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
            vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
            vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
            vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
            vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
            vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

        INSERT IGNORE INTO rpt_location_yearly_summeries
            (`year`, location_id, location_id_name,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        SELECT
            v_year, v_loc_id, v_loc_name,
            SUM(vt_va_count_1), SUM(vt_va_count_2), SUM(vt_va_count_3), SUM(vt_va_count_4), SUM(vt_va_count_5),
            SUM(vt_va_count_6), SUM(vt_va_count_7), SUM(vt_va_count_8), SUM(vt_va_count_9), SUM(vt_va_count_10),
            SUM(vt_va_count_11), SUM(vt_va_count_12), SUM(vt_va_count_13), SUM(vt_va_count_14), SUM(vt_va_count_15),
            SUM(vt_va_count_16), SUM(vt_va_count_17), SUM(vt_va_count_18), SUM(vt_va_count_19), SUM(vt_va_count_20),
            SUM(vt_va_count_21), SUM(vt_va_count_22), SUM(vt_va_count_23), SUM(vt_va_count_24), SUM(vt_va_count_25),
            SUM(vt_va_count_26), SUM(vt_va_count_27), SUM(vt_va_count_28), SUM(vt_va_count_29), SUM(vt_va_count_30)
        FROM rpt_location_hourly_summeries
        WHERE location_id = v_loc_id AND `date` BETWEEN v_start_datetime AND v_end_datetime
        ON DUPLICATE KEY UPDATE
            vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
            vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
            vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
            vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
            vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
            vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
            vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
            vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
            vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
            vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
            vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
            vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
            vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
            vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
            vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
            vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
            vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
            vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
            vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
            vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
            vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
            vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
            vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
            vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
            vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
            vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
            vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
            vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
            vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
            vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

        INSERT IGNORE INTO rpt_all_location_hourly_summeries
            (`date`, `year`, `month`, `day`, `hour`,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        VALUES
            (v_date, v_year, v_month, v_day, v_hour,
             (LOCATE(',1,',  v_list) > 0), (LOCATE(',2,',  v_list) > 0), (LOCATE(',3,',  v_list) > 0),
             (LOCATE(',4,',  v_list) > 0), (LOCATE(',5,',  v_list) > 0), (LOCATE(',6,',  v_list) > 0),
             (LOCATE(',7,',  v_list) > 0), (LOCATE(',8,',  v_list) > 0), (LOCATE(',9,',  v_list) > 0),
             (LOCATE(',10,', v_list) > 0), (LOCATE(',11,', v_list) > 0), (LOCATE(',12,', v_list) > 0),
             (LOCATE(',13,', v_list) > 0), (LOCATE(',14,', v_list) > 0), (LOCATE(',15,', v_list) > 0),
             (LOCATE(',16,', v_list) > 0), (LOCATE(',17,', v_list) > 0), (LOCATE(',18,', v_list) > 0),
             (LOCATE(',19,', v_list) > 0), (LOCATE(',20,', v_list) > 0), (LOCATE(',21,', v_list) > 0),
             (LOCATE(',22,', v_list) > 0), (LOCATE(',23,', v_list) > 0), (LOCATE(',24,', v_list) > 0),
             (LOCATE(',25,', v_list) > 0), (LOCATE(',26,', v_list) > 0), (LOCATE(',27,', v_list) > 0),
             (LOCATE(',28,', v_list) > 0), (LOCATE(',29,', v_list) > 0), (LOCATE(',30,', v_list) > 0))
        ON DUPLICATE KEY UPDATE
             vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
             vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
             vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
             vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
             vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
             vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
             vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
             vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
             vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
             vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
             vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
             vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
             vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
             vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
             vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
             vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
             vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
             vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
             vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
             vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
             vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
             vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
             vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
             vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
             vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
             vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
             vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
             vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
             vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
             vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

        INSERT IGNORE INTO rpt_all_location_daily_summeries
            (`date`, `year`, `month`, `day`,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        SELECT
            v_date, v_year, v_month, v_day,
            SUM(vt_va_count_1), SUM(vt_va_count_2), SUM(vt_va_count_3), SUM(vt_va_count_4), SUM(vt_va_count_5),
            SUM(vt_va_count_6), SUM(vt_va_count_7), SUM(vt_va_count_8), SUM(vt_va_count_9), SUM(vt_va_count_10),
            SUM(vt_va_count_11), SUM(vt_va_count_12), SUM(vt_va_count_13), SUM(vt_va_count_14), SUM(vt_va_count_15),
            SUM(vt_va_count_16), SUM(vt_va_count_17), SUM(vt_va_count_18), SUM(vt_va_count_19), SUM(vt_va_count_20),
            SUM(vt_va_count_21), SUM(vt_va_count_22), SUM(vt_va_count_23), SUM(vt_va_count_24), SUM(vt_va_count_25),
            SUM(vt_va_count_26), SUM(vt_va_count_27), SUM(vt_va_count_28), SUM(vt_va_count_29), SUM(vt_va_count_30)
        FROM rpt_location_hourly_summeries
        WHERE `date` BETWEEN v_start_datetime AND v_end_datetime
        ON DUPLICATE KEY UPDATE
            vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
            vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
            vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
            vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
            vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
            vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
            vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
            vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
            vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
            vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
            vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
            vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
            vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
            vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
            vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
            vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
            vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
            vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
            vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
            vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
            vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
            vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
            vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
            vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
            vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
            vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
            vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
            vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
            vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
            vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

        INSERT IGNORE INTO rpt_all_location_monthly_summeries
            (`year`, `month`,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        SELECT
            v_year, v_month,
            SUM(vt_va_count_1), SUM(vt_va_count_2), SUM(vt_va_count_3), SUM(vt_va_count_4), SUM(vt_va_count_5),
            SUM(vt_va_count_6), SUM(vt_va_count_7), SUM(vt_va_count_8), SUM(vt_va_count_9), SUM(vt_va_count_10),
            SUM(vt_va_count_11), SUM(vt_va_count_12), SUM(vt_va_count_13), SUM(vt_va_count_14), SUM(vt_va_count_15),
            SUM(vt_va_count_16), SUM(vt_va_count_17), SUM(vt_va_count_18), SUM(vt_va_count_19), SUM(vt_va_count_20),
            SUM(vt_va_count_21), SUM(vt_va_count_22), SUM(vt_va_count_23), SUM(vt_va_count_24), SUM(vt_va_count_25),
            SUM(vt_va_count_26), SUM(vt_va_count_27), SUM(vt_va_count_28), SUM(vt_va_count_29), SUM(vt_va_count_30)
        FROM rpt_location_hourly_summeries
        WHERE `date` BETWEEN v_start_datetime AND v_end_datetime
        ON DUPLICATE KEY UPDATE
            vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
            vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
            vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
            vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
            vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
            vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
            vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
            vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
            vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
            vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
            vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
            vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
            vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
            vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
            vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
            vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
            vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
            vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
            vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
            vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
            vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
            vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
            vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
            vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
            vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
            vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
            vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
            vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
            vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
            vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

        INSERT IGNORE INTO rpt_all_location_yearly_summeries
            (`year`,
             vt_va_count_1, vt_va_count_2, vt_va_count_3, vt_va_count_4, vt_va_count_5,
             vt_va_count_6, vt_va_count_7, vt_va_count_8, vt_va_count_9, vt_va_count_10,
             vt_va_count_11, vt_va_count_12, vt_va_count_13, vt_va_count_14, vt_va_count_15,
             vt_va_count_16, vt_va_count_17, vt_va_count_18, vt_va_count_19, vt_va_count_20,
             vt_va_count_21, vt_va_count_22, vt_va_count_23, vt_va_count_24, vt_va_count_25,
             vt_va_count_26, vt_va_count_27, vt_va_count_28, vt_va_count_29, vt_va_count_30)
        SELECT
            v_year,
            SUM(vt_va_count_1), SUM(vt_va_count_2), SUM(vt_va_count_3), SUM(vt_va_count_4), SUM(vt_va_count_5),
            SUM(vt_va_count_6), SUM(vt_va_count_7), SUM(vt_va_count_8), SUM(vt_va_count_9), SUM(vt_va_count_10),
            SUM(vt_va_count_11), SUM(vt_va_count_12), SUM(vt_va_count_13), SUM(vt_va_count_14), SUM(vt_va_count_15),
            SUM(vt_va_count_16), SUM(vt_va_count_17), SUM(vt_va_count_18), SUM(vt_va_count_19), SUM(vt_va_count_20),
            SUM(vt_va_count_21), SUM(vt_va_count_22), SUM(vt_va_count_23), SUM(vt_va_count_24), SUM(vt_va_count_25),
            SUM(vt_va_count_26), SUM(vt_va_count_27), SUM(vt_va_count_28), SUM(vt_va_count_29), SUM(vt_va_count_30)
        FROM rpt_location_hourly_summeries
        WHERE `date` BETWEEN v_start_datetime AND v_end_datetime
        ON DUPLICATE KEY UPDATE
            vt_va_count_1  = vt_va_count_1  + VALUES(vt_va_count_1),
            vt_va_count_2  = vt_va_count_2  + VALUES(vt_va_count_2),
            vt_va_count_3  = vt_va_count_3  + VALUES(vt_va_count_3),
            vt_va_count_4  = vt_va_count_4  + VALUES(vt_va_count_4),
            vt_va_count_5  = vt_va_count_5  + VALUES(vt_va_count_5),
            vt_va_count_6  = vt_va_count_6  + VALUES(vt_va_count_6),
            vt_va_count_7  = vt_va_count_7  + VALUES(vt_va_count_7),
            vt_va_count_8  = vt_va_count_8  + VALUES(vt_va_count_8),
            vt_va_count_9  = vt_va_count_9  + VALUES(vt_va_count_9),
            vt_va_count_10 = vt_va_count_10 + VALUES(vt_va_count_10),
            vt_va_count_11 = vt_va_count_11 + VALUES(vt_va_count_11),
            vt_va_count_12 = vt_va_count_12 + VALUES(vt_va_count_12),
            vt_va_count_13 = vt_va_count_13 + VALUES(vt_va_count_13),
            vt_va_count_14 = vt_va_count_14 + VALUES(vt_va_count_14),
            vt_va_count_15 = vt_va_count_15 + VALUES(vt_va_count_15),
            vt_va_count_16 = vt_va_count_16 + VALUES(vt_va_count_16),
            vt_va_count_17 = vt_va_count_17 + VALUES(vt_va_count_17),
            vt_va_count_18 = vt_va_count_18 + VALUES(vt_va_count_18),
            vt_va_count_19 = vt_va_count_19 + VALUES(vt_va_count_19),
            vt_va_count_20 = vt_va_count_20 + VALUES(vt_va_count_20),
            vt_va_count_21 = vt_va_count_21 + VALUES(vt_va_count_21),
            vt_va_count_22 = vt_va_count_22 + VALUES(vt_va_count_22),
            vt_va_count_23 = vt_va_count_23 + VALUES(vt_va_count_23),
            vt_va_count_24 = vt_va_count_24 + VALUES(vt_va_count_24),
            vt_va_count_25 = vt_va_count_25 + VALUES(vt_va_count_25),
            vt_va_count_26 = vt_va_count_26 + VALUES(vt_va_count_26),
            vt_va_count_27 = vt_va_count_27 + VALUES(vt_va_count_27),
            vt_va_count_28 = vt_va_count_28 + VALUES(vt_va_count_28),
            vt_va_count_29 = vt_va_count_29 + VALUES(vt_va_count_29),
            vt_va_count_30 = vt_va_count_30 + VALUES(vt_va_count_30);

    END IF;
END;