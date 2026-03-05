<?php

namespace Database\Seeders\Pew;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class CameraLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path('database/csv/pew/locations_data.csv');
        Log::channel('stack')->info("Starting Camera & Location seeding from CSV: {$path}");

        if (!file_exists($path)) {
            $message = "CSV file not found at: {$path}";
            Log::channel('stack')->error($message);
            $this->command->error($message);
            return;
        }

        $file = fopen($path, 'r');
        $headers = fgetcsv($file); // First row (CSV headers)

        if (!$headers) {
            Log::error("No headers found in CSV file.");
            $this->command->error("Invalid CSV: Missing headers.");
            fclose($file);
            return;
        }

        $rowCount = 0;
        $insertedDistricts = 0;
        $skippedDistricts = 0;

        $insertedCities = 0;
        $skippedCities = 0;

        $insertedAreas = 0;
        $skippedAreas = 0;

        $insertedLocations = 0;
        $skippedLocations = 0;

        $insertedCameras = 0;
        $skippedCameras = 0;

        $failedRows = 0;
        $lookup_country = null;
        $lookup_state = null;
        $lookup_district = null;
        $lookup_city = null;
        $lookup_area = null;

        while (($row = fgetcsv($file)) !== false) {
            $rowCount++;

            try {
                $data = @array_combine($headers, $row);
                if (!$data || empty($data['camera_name'])) {
                    Log::warning("Skipping row {$rowCount}: Invalid or missing camera_name");
                    continue;
                }

                // Normalize strings
                $cameraName = trim($data['camera_name']);
                $cameraReferenceId = trim($data['camera_reference_id']);
                $locationName = trim($data['location_name'] ?? '');
                $latitude = $data['latitude'] ?? null;
                $longitude = $data['longitude'] ?? null;
                $areaName = trim($data['area_name'] ?? '');
                $districtName = trim($data['district_name'] ?? '');
                $cityName = trim($data['city_name'] ?? '');
                $stateName = trim($data['state_name']);
                $stateAbbreviation = trim($data['state_abbreviation']);
                $countryName = trim($data['country_name']);
                $countryCodeAlpha2 = trim($data['country_code_alpha2']);
                $countryCodeNum = trim($data['country_code_num']);

                Log::info("[Row {$rowCount}] Processing camera '{$cameraName}' under location '{$locationName}'");

                // find country or add if not found
                if (!$lookup_country || $lookup_country->name !== $countryName) {
                    $lookup_country = DB::table('lookup_countries')
                        ->where('name', $countryName)
                        ->first();
                    if (!$lookup_country) {
                        $countryId = DB::table('lookup_countries')->insertGetId([
                            'name' => $countryName,
                            'code_alpha2' => $countryCodeAlpha2,
                            'code_num' => $countryCodeNum,
                            'status' => 'active',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $lookup_country = DB::table('lookup_countries')->where('id', $countryId)->first();
                        Log::info("[Row {$rowCount}] Inserted new country '{$countryName}' (ID: {$countryId})");
                    }
                }

                // find state or add if not found
                if (!$lookup_state || $lookup_state->name !== $stateName) {
                    $lookup_state = DB::table('lookup_states')
                        ->where('name', $stateName)
                        ->where('country_id', $lookup_country->id)
                        ->first();

                    if (!$lookup_state) {
                        $stateId = DB::table('lookup_states')->insertGetId([
                            'name' => $stateName,
                            'abbreviation' => $stateAbbreviation,
                            'country_id' => $lookup_country->id,
                            'status' => 'active',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $lookup_state = DB::table('lookup_states')->where('id', $stateId)->first();
                        Log::info("[Row {$rowCount}] Inserted new state '{$stateName}' (ID: {$stateId})");
                    }
                }


                // find district or add if not found
                if (!$lookup_district || $lookup_district->name !== $districtName) {
                    $lookup_district = DB::table('lookup_districts')
                        ->where('name', $districtName)
                        ->where('country_id', $lookup_country->id)
                        ->where('state_id', $lookup_state->id)
                        ->first();

                    if (!$lookup_district) {
                        $districtId = DB::table('lookup_districts')->insertGetId([
                            'name' => $districtName,
                            'country_id' => $lookup_country->id,
                            'country_id_name' => $lookup_country->name,
                            'state_id' => $lookup_state->id,
                            'state_id_name' => $lookup_state->name,
                            'status' => 'active',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $lookup_district = DB::table('lookup_districts')->where('id', $districtId)->first();
                        $insertedDistricts++;
                        Log::info("[Row {$rowCount}] Inserted new district '{$districtName}' (ID: {$districtId})");
                    }
                }


                // find city  or add if not found
                if (!$lookup_city || $lookup_city->name !== $cityName) {
                    $lookup_city = DB::table('lookup_cities')
                        ->where('name', $cityName)
                        ->where('state_id', $lookup_state->id)
                        ->first();

                    if (!$lookup_city) {
                        $cityId = DB::table('lookup_cities')->insertGetId([
                            'name' => $cityName,
                            'state_id' => $lookup_state->id,
                            'state_id_name' => $lookup_state->name,
                            'country_id' => $lookup_country->id,
                            'country_id_name' => $lookup_country->name,
                            'status' => 'active',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $lookup_city = DB::table('lookup_cities')->where('id', $cityId)->first();
                        $insertedCities++;

                        Log::info("[Row {$rowCount}] Inserted new city '{$cityName}' (ID: {$cityId})");
                    }
                }


                // find area  or add if not found
                if (!$lookup_area || $lookup_area->name !== $areaName) {
                    $lookup_area = DB::table('lookup_areas')
                        ->where('name', $areaName)
                        ->where('district_id', $lookup_district->id)
                        ->first();

                    if (!$lookup_area) {
                        $areaId = DB::table('lookup_areas')->insertGetId([
                            'name' => $areaName,
                            'district_id' => $lookup_district->id,
                            'district_id_name' => $lookup_district->name,
                            'city_id' => $lookup_city->id,
                            'city_id_name' => $lookup_city->name,
                            'status' => 'active',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $lookup_area = DB::table('lookup_areas')->where('id', $areaId)->first();
                        $insertedAreas++;

                        Log::info("[Row {$rowCount}] Inserted new area '{$areaName}' (ID: {$areaId})");
                    }
                }

                // Check existing location
                $lookup_location = DB::table('locations')
                    ->where('reference_location_id', $locationName)
                    ->where('district_id', $lookup_district->id)
                    ->where('area_id', $lookup_area->id)
                    ->first();

                if (!$lookup_location) {
                    $locationId = DB::table('locations')->insertGetId([
                        'reference_location_id' => $locationName,
                        'name' => $locationName,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'district_id' => $lookup_district->id,
                        'district_id_name' => $lookup_district->name,
                        'city_id' => $lookup_city->id,
                        'city_id_name' => $lookup_city->name,
                        'area_id' => $lookup_area->id,
                        'area_id_name' => $lookup_area->name,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $lookup_location = DB::table('locations')->where('id', $locationId)->first();
                    $insertedLocations++;
                    Log::info("[Row {$rowCount}] Inserted new location '{$locationName}' (ID: {$locationId})");
                } else {
                    $locationId = $lookup_location->id;
                    $skippedLocations++;
                    $this->command->warn("[Row {$rowCount}] Skipped existing locationName '{$locationName}' (ID: {$locationId})");
                    Log::info("[Row {$rowCount}] Skipped existing location '{$locationName}' (ID: {$locationId})");
                }

                // Check existing camera
                $existingCamera = DB::table('cameras')->where('name', $cameraName)->first();

                if (!$existingCamera) {
                    DB::table('cameras')->insert([
                        'reference_camera_id' => $data['reference_camera_id'] ?? $cameraName,
                        'name' => $cameraName,
                        'location_id' => $locationId,
                        'location_id_name' => $locationName,
                        'district_id' => $lookup_district->id,
                        'district_id_name' => $lookup_district->name,
                        'city_id' => $lookup_city->id,
                        'city_id_name' => $lookup_city->name,
                        'area_id' => $lookup_area->id,
                        'area_id_name' => $lookup_area->name,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $insertedCameras++;
                    Log::info("[Row {$rowCount}] Inserted new camera '{$cameraName}'");
                } else {
                    $skippedCameras++;
                    Log::info("[Row {$rowCount}] Skipped existing camera '{$cameraName}' (ID: {$existingCamera->id})");
                }
            } catch (Throwable $e) {
                $failedRows++;
                Log::error("[Row {$rowCount}] Failed to process due to error: " . $e->getMessage(), [
                    'row_data' => $row,
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        fclose($file);

        // Summary logging
        $summary = [
            'total_rows' => $rowCount,
            'districts_inserted' => $insertedDistricts,
            'districts_skipped' => $skippedDistricts,
            'areas_inserted' => $insertedAreas,
            'areas_skipped' => $skippedAreas,
            'locations_inserted' => $insertedLocations,
            'locations_skipped' => $skippedLocations,
            'cameras_inserted' => $insertedCameras,
            'cameras_skipped' => $skippedCameras,
            'failed_rows' => $failedRows,
        ];

        Log::info("Seeding Summary", $summary);

        $this->command->info("Seeder finished!");
        $this->command->info("Total Rows: {$rowCount}");
        $this->command->info("Districts - Inserted: {$insertedDistricts}, Skipped: {$skippedDistricts}");
        $this->command->info("Areas - Inserted: {$insertedAreas}, Skipped: {$skippedAreas}");
        $this->command->info("Locations - Inserted: {$insertedLocations}, Skipped: {$skippedLocations}");
        $this->command->info("Cameras - Inserted: {$insertedCameras}, Skipped: {$skippedCameras}");
        $this->command->info("Failed Rows: {$failedRows}");
    }
}
