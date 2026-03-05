<?php

namespace Database\Seeders\Khi;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CameraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();
        DB::table('cameras')->truncate();
        DB::unprepared(file_get_contents(base_path('database/sql/khi/cameras.sql')));
    }
}
