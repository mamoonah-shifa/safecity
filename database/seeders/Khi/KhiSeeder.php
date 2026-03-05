<?php

namespace Database\Seeders\Khi;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class KhiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $this->call([
            LookupDistrictSeeder::class, 
            LookupCitySeeder::class, 
            LookupAreaSeeder::class,
            LocationSeeder::class,
            CameraSeeder::class,
            LookupPostingSeeder::class,
            LookupUnitSeeder::class,
            LookupShiftSeeder::class,
        ]);
    }
}
