<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LookupViolationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();
        Schema::disableForeignKeyConstraints();
        DB::table('lookup_violation_types')->truncate();
        
        Schema::enableForeignKeyConstraints();
        DB::unprepared(file_get_contents(base_path('database/sql/lookup_violation_types.sql')));
         Model::reguard();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
