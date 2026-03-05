<?php

namespace Database\Seeders\Khi;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LookupPostingSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lookup_postings')->delete();
        DB::statement('ALTER TABLE lookup_postings AUTO_INCREMENT = 1;');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        DB::unprepared(file_get_contents(base_path('database/sql/khi/lookup_postings.sql')));
    }
}
