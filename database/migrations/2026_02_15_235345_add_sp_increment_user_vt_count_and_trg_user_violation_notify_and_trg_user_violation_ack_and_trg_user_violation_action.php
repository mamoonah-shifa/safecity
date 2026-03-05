<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const MAX_VT_TYPES = 50;

    public function up(): void
    {
        $this->createTrigger(
            'trg_user_violation_notify',
            'notified_at',
            'vt_count_',
            'total_violation_count'
        );
        $this->createTrigger(
            'trg_user_violation_ack',
            'acknowledged_at',
            'vt_ack_count_',
            'total_ack_count',
            true
        );
        $this->createTrigger(
            'trg_user_violation_action',
            'action_taken_at',
            'vt_ac_',
            'total_action_count',
            true
        );
    }

    private function createTrigger($triggerName, $datetimeColumn, $vtPrefix, $totalColumn, $checkUpdate = false)
    {
        DB::unprepared("DROP TRIGGER IF EXISTS $triggerName");
        $triggerSql =
            "CREATE TRIGGER $triggerName " . ($checkUpdate ? "AFTER UPDATE" : "AFTER INSERT") . "
            ON user_violation_notifications
            FOR EACH ROW
            BEGIN
                DECLARE v_violation_ids JSON;
                DECLARE v_type_id INT;
                DECLARE v_idx INT DEFAULT 0;
                DECLARE v_len INT;
                DECLARE v_date DATE;
                DECLARE v_year INT;
                DECLARE v_month INT;
                DECLARE v_day INT;
                DECLARE v_hour INT;
            ";

        if ($checkUpdate) {
            $triggerSql .= "IF NEW.$datetimeColumn IS NOT NULL AND OLD.$datetimeColumn IS NULL THEN";
        }

        $triggerSql .= "
            SET v_date  = DATE(NEW.$datetimeColumn);
            SET v_year  = YEAR(NEW.$datetimeColumn);
            SET v_month = MONTH(NEW.$datetimeColumn);
            SET v_day   = DAY(NEW.$datetimeColumn);
            SET v_hour  = HOUR(NEW.$datetimeColumn);

            SELECT violation_ids
            INTO v_violation_ids
            FROM violations
            WHERE id = NEW.violation_id
            LIMIT 1;

            IF v_violation_ids IS NOT NULL AND JSON_VALID(v_violation_ids) THEN
                SET v_len = JSON_LENGTH(v_violation_ids);

            WHILE v_idx < v_len DO
                SET v_type_id = JSON_UNQUOTE(JSON_EXTRACT(v_violation_ids, CONCAT('$[',v_idx,']')));
            ";

        for ($i = 1; $i <= self::MAX_VT_TYPES; $i++) {
            $triggerSql .= "
                IF v_type_id = $i THEN 
                INSERT INTO rpt_user_hourly_summaries(`date`,`year`,`month`,`day`,`hour`,`user_id`,`user_name`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,v_month,v_day,v_hour,NEW.user_id,NEW.user_name,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1, $totalColumn = $totalColumn + 1;
                INSERT INTO rpt_all_user_hourly_summaries(`date`,`year`,`month`,`day`,`hour`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,v_month,v_day,v_hour,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1, $totalColumn = $totalColumn + 1;
                INSERT INTO rpt_user_daily_summaries(`date`,`year`,`month`,`day`,`user_id`,`user_name`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,v_month,v_day, NEW.user_id,NEW.user_name,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1, $totalColumn = $totalColumn + 1;
                INSERT INTO rpt_all_user_daily_summaries(`date`,`year`,`month`,`day`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,v_month,v_day,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1,$totalColumn = $totalColumn + 1;
                INSERT INTO rpt_user_monthly_summaries(`date`,`year`,`month`,`user_id`,`user_name`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,v_month,NEW.user_id,NEW.user_name,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1, $totalColumn = $totalColumn + 1;
                INSERT INTO rpt_all_user_monthly_summaries(`date`,`year`,`month`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,v_month,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1, $totalColumn = $totalColumn + 1;
                INSERT INTO rpt_user_yearly_summaries(`date`,`year`,`user_id`,`user_name`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,NEW.user_id,NEW.user_name,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1, $totalColumn = $totalColumn + 1;
                INSERT INTO rpt_all_user_yearly_summaries(`date`,`year`,{$vtPrefix}{$i},$totalColumn) VALUES (v_date,v_year,1,1) ON DUPLICATE KEY UPDATE {$vtPrefix}{$i} = {$vtPrefix}{$i} + 1, $totalColumn = $totalColumn + 1;
                END IF;
            ";
        }
        $triggerSql .= "
                    SET v_idx = v_idx + 1;
                END WHILE;
            END IF;
            " . ($checkUpdate ? "END IF;" : "") . "
        END
        ";
        DB::unprepared($triggerSql);
    }
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS trg_user_violation_notify");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_user_violation_ack");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_user_violation_action");
    }
};
