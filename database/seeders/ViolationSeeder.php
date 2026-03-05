<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ViolationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();

        // Disable FK checks for delete
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Delete dependent rows first
        DB::table('violation_challan_violation')->delete();

        // Then delete from violations
        DB::table('violations')->delete();

        // Re-enable FK checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Now load your SQL file which inserts new data
        // DB::unprepared(file_get_contents(base_path('database/sql/violations.sql')));

        Model::reguard();
    }
}
