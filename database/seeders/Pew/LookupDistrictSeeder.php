<?php

namespace Database\Seeders\Pew;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LookupDistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();
		DB::table('lookup_districts')->truncate();
		DB::unprepared(file_get_contents(base_path('database/sql/pew/lookup_districts.sql')));
    }
}
