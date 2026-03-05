<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LookupViolatoinActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {    
        Model::unguard();
         
        Schema::disableForeignKeyConstraints();
        DB::table('lookup_violation_actions')->truncate();
        Schema::enableForeignKeyConstraints();
        DB::unprepared(file_get_contents(base_path('database/sql/lookup_violation_actions.sql')));
    }
}
