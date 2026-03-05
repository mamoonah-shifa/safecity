<?php

namespace Database\Seeders;

use Database\Seeders\Khi\KhiSeeder;
use Database\Seeders\Pew\PewSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $clientCode = env('CLIENT_CODE', 'khi');

        $this->call([
            LookupCountrySeeder::class,
            LookupStateSeeder::class,
            LookupViolationCategorySeeder::class,
            LookupViolationTypeSeeder::class,
            // LookupViolationTypeCodeSeeder::class,
            LookupViolatoinActionSeeder::class,
            MasterSeeder::class,
            UserTableSeeder::class,
            AppSettingTableSeeder::class,
            ViolationChallanSeeder::class,
            VehicleManufactureUploadSeeder::class,
            AdminConfigSectionSeeder::class,
            AdminConfigSeeder::class,
            LookupUserIconSeeder::class,
            LookupViolationCategoryTypeSeeder::class,
        ]);

        if ($clientCode === 'khi') {
            $this->call(KhiSeeder::class);
        } else if ($clientCode === 'pew') {
            $this->call(PewSeeder::class);
        }
    }
}
