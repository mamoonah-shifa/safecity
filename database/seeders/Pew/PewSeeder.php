<?php

namespace Database\Seeders\Pew;

use Illuminate\Database\Seeder;

class PewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            LookupDistrictSeeder::class,
            LookupCitySeeder::class,
            CameraLocationSeeder::class,
            UpdateUserLocationSeeder::class,
        ]);
    }
}
