<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LookupViolationCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lookup_violation_categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categories = [
            ['id' => 1, 'name' => 'AVLC', 'is_active' => true, 'order_by' => 1],
            ['id' => 2, 'name' => 'Excise', 'is_active' => true, 'order_by' => 2],
            ['id' => 3, 'name' => 'Arming', 'is_active' => true, 'order_by' => 3],
            ['id' => 4, 'name' => 'Unknown', 'is_active' => true, 'order_by' => 4],
            ['id' => 5, 'name' => 'CRO Arming', 'is_active' => true, 'order_by' => 5],
            ['id' => 6, 'name' => 'FR Arming', 'is_active' => true, 'order_by' => 6],
        ];


        DB::table('lookup_violation_categories')->insert($categories);
    }
}
