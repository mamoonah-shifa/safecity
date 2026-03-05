<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        Schema::disableForeignKeyConstraints();
        DB::table('users')->truncate();
        DB::unprepared(file_get_contents(base_path('database/sql/users.sql')));
        Schema::enableForeignKeyConstraints();
        Model::reguard();
    }
}
