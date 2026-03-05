<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $filePath = base_path('database/triggers/trigger_for_vt_va_counts.sql');
        if (!file_exists($filePath)) {
            throw new \Exception("SQL file not found: {$filePath}");
        }
        $sql = file_get_contents($filePath);
        DB::unprepared($sql);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_violations_vt_va_after_update;');
    }
};
