<?php

namespace Database\Seeders;

use App\Models\VehicleManufacture;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class VehicleManufactureUploadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFilePath = base_path('database/csv/vehicleManufactureImport.csv');

        if (!file_exists($csvFilePath)) {
            Log::error("VehicleManufactureUploadSeeder: CSV file not found at path: {$csvFilePath}");
            $this->command->error("CSV file not found: {$csvFilePath}");
            return;
        }

        Log::info("VehicleManufactureUploadSeeder: Starting seeding process.");

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            VehicleManufacture::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            if (($csvFile = fopen($csvFilePath, 'r')) === false) {
                Log::error("VehicleManufactureUploadSeeder: Failed to open CSV file: {$csvFilePath}");
                $this->command->error("Unable to open CSV file: {$csvFilePath}");
                return;
            }

            $headerSkipped = false;
            $insertData = [];
            $rowNumber = 0;

            while (($data = fgetcsv($csvFile)) !== false) {
                $rowNumber++;

                // Skip empty rows
                if (empty($data) || count($data) < 2) {
                    Log::warning("VehicleManufactureUploadSeeder: Skipped invalid or empty row at line {$rowNumber}.");
                    continue;
                }

                if (!$headerSkipped && strtolower($data[0]) === 'manufacture_name') {
                    $headerSkipped = true;
                    Log::info("VehicleManufactureUploadSeeder: Header row skipped.");
                    continue;
                }

                $insertData[] = [
                    'manufacture_name' => trim($data[0]),
                    'manufacture_key'  => trim($data[1]),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }

            fclose($csvFile);

            if (!empty($insertData)) {
                VehicleManufacture::insert($insertData);

                Log::info("VehicleManufactureUploadSeeder: Successfully inserted " . count($insertData) . " records.");
                $this->command->info("VehicleManufactureUploadSeeder: Inserted " . count($insertData) . " records successfully.");
            } else {
                Log::warning("VehicleManufactureUploadSeeder: No valid data found in CSV file.");
                $this->command->warn("No valid data found in CSV file.");
            }
        } catch (Exception $e) {
            Log::error("VehicleManufactureUploadSeeder: Exception occurred - " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            $this->command->error("Seeder failed: " . $e->getMessage());
        }

        Log::info("VehicleManufactureUploadSeeder: Seeding process completed.");
    }
}
