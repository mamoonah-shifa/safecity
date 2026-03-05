<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LookupStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();
		DB::table('lookup_states')->truncate();
		DB::unprepared(file_get_contents(base_path('database/sql/lookup_states.sql')));
    }
}
