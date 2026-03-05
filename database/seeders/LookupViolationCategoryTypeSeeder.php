<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LookupViolationCategoryTypeSeeder extends Seeder
{
    public function run(): void
    {
        try {
            DB::beginTransaction();

            // FR Categories
            DB::table('lookup_violation_categories')
                ->whereIn('id', [6, 7])
                ->update([
                    'category_type' => 'FR',
                    'updated_at' => now(),
                ]);

            // ANPR Categories
            DB::table('lookup_violation_categories')
                ->whereIn('id', [1, 2, 3, 4, 5])
                ->update([
                    'category_type' => 'ANPR',
                    'updated_at' => now(),
                ]);

            DB::commit();

            Log::info('LookupViolationCategoryTypeSeeder executed successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('LookupViolationCategoryTypeSeeder failed', [
                'error' => $e->getMessage()
            ]);
        }
    }
}
