<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppSettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();
        DB::table('app_setting')->truncate();
        $records = [
            [
                'key' => 'version_number',
                'value' => 'v3.12.9',
                'status' => 'Updated',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'key' => 'version_number',
                'value' => 'v1.1',
                'status' => 'Deprecated',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            [
                'key' => 'version_number',
                'value' => 'v1.0.1',
                'status' => 'Beta',
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ],
        ];

        foreach ($records as $record) {
            DB::table('app_setting')->updateOrInsert(
                ['key' => $record['key'], 'value' => $record['value']], // Match condition
                $record
            );
        }
    }
}
