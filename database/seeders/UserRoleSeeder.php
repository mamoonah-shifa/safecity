<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    
    {
        Model::unguard();
        Schema::disableForeignKeyConstraints();
		DB::table('roles')->truncate();
        
        Schema::enableForeignKeyConstraints();
		DB::unprepared(file_get_contents(base_path('database/sql/user_roles.sql')));
        Model::reguard();
    }
}
