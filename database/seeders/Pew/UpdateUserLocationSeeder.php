<?php

namespace Database\Seeders\Pew;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateUserLocationSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        // Schema::disableForeignKeyConstraints();
        // DB::table('users')->truncate();
        // Schema::enableForeignKeyConstraints();
        DB::unprepared(file_get_contents(base_path('database/sql/pew/update_users_location.sql')));
        Model::reguard();
    }
}
