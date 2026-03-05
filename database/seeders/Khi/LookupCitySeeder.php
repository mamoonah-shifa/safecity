<?php

namespace Database\Seeders\Khi;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LookupCitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();
		DB::table('lookup_cities')->truncate();
		DB::unprepared(file_get_contents(base_path('database/sql/khi/lookup_cities.sql')));
    }
}
