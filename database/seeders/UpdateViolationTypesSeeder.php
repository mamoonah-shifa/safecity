<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateViolationTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    // {
    //     // Criminal Category
    //     DB::table('lookup_violation_types')
    //         ->whereIn('name', ['Criminal', 'Stolen', 'Snatched', 'Burnt', 'Wanted'])
    //         ->update([
    //             'violation_category_id' => 1,
    //             'violation_category_id_name' => 'Criminal'
    //         ]);

    //     // AVLC Category
    //     DB::table('lookup_violation_types')
    //         ->whereIn('name', ['Excise', 'Applied For Registration', 'Violation Not Registered AFR', 'Violation Not Registered APL'])
    //         ->update([
    //             'violation_category_id' => 2,
    //             'violation_category_id_name' => 'AVLC'
    //         ]);

    //     // Traffic Category
    //     DB::table('lookup_violation_types')
    //         ->whereIn('name', [
    //             'Seat Belt',
    //             'Mobile Use',
    //             'Num Plate Mismatched',
    //             'Color Mismatched',
    //             'Made Mismatched',
    //             'Type Mismatched',
    //             'Government Vehicle'
    //         ])
    //         ->update([
    //             'violation_category_id' => 3,
    //             'violation_category_id_name' => 'Trafic'
    //         ]);

    //     // Unknown Category
    //     DB::table('lookup_violation_types')
    //         ->whereIn('name', ['Violation Unknown'])
    //         ->update([
    //             'violation_category_id' => 5,
    //             'violation_category_id_name' => 'Unknown'
    //         ]);

    //     DB::table('lookup_violation_types')
    //         ->whereIn('name', ['CRO Arming', 'Government Arming', 'FR Arming'])
    //         ->update([
    //             'violation_category_id' => 6,
    //             'violation_category_id_name' => 'Arming'
    //         ]);
    // }

    {
        // AVLC
        DB::table('lookup_violation_types')
            ->whereIn('name', ['Wanted', 'Stolen', 'Burnt', 'Snatched'])
            ->update([
                'color_code' => 'red'
            ]);

        // EXCISE
        DB::table('lookup_violation_types')
            ->whereIn('name', [
                'Manufacture Mismatch',
                'Color Mismatch',
                'Type Mismatch'
            ])
            ->update([
                'violation_category_id_name' => 'EXCISE',
                'color_code' => 'blue'
            ]);

        // CRO ARMING
        DB::table('lookup_violation_types')
            ->whereIn('name', [
                'CTD Redbook',
                'CTD Blackbook',
                'CTD Graybook'
            ])
            ->update([
                'color_code' => 'red'
            ]);

        // Unknown
        DB::table('lookup_violation_types')
            ->where('name', 'Number Plate')
            ->update([
                'color_code' => 'green'
            ]);

        // Arming
        DB::table('lookup_violation_types')
            ->where('name', 'Govt Arming')
            ->update([
                'color_code' => 'red'
            ]);
    }
}
