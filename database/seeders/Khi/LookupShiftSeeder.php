<?php

namespace Database\Seeders\Khi;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LookupShiftSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lookup_shifts')->truncate();
        DB::statement('ALTER TABLE lookup_shifts AUTO_INCREMENT = 1;');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $sqlFile = base_path('database/sql/khi/lookup_shifts.sql');
        if (file_exists($sqlFile)) {
            DB::unprepared(file_get_contents($sqlFile));
        } else {
            throw new \Exception("SQL file not found: $sqlFile");
        }
    }
}
