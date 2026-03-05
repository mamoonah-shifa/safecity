<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class CameraLocationSeeder extends Seeder
{
    public function run(): void
    {
        $cameraCsv = base_path('database/csv/khi/locations_data.csv');
        $coordCsv  = base_path('database/csv/khi/site_coordinates.csv');

        Log::info('CameraLocationSeeder started', [
            'camera_csv' => $cameraCsv,
            'coordinates_csv' => $coordCsv,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 1️⃣ Load Coordinates CSV
        |--------------------------------------------------------------------------
        */
        $coordinates = [];

        $coordFile = fopen($coordCsv, 'r');
        $coordHeaders = fgetcsv($coordFile);

        while (($row = fgetcsv($coordFile)) !== false) {
            $data = array_combine($coordHeaders, $row);

            if (empty($data['Location'])) {
                continue;
            }

            $locationKey = trim($data['Location']);

            $coordinates[$locationKey] = [
                'latitude'  => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'area'      => trim($data['area_name'] ?? ''),
                'district'  => trim($data['district_name'] ?? ''),
            ];
        }
        fclose($coordFile);

        Log::info('🗺️ Coordinates CSV loaded', [
            'total_locations' => count($coordinates)
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ Process Cameras CSV
        |--------------------------------------------------------------------------
        */
        $file = fopen($cameraCsv, 'r');
        $headers = fgetcsv($file);

        $row = 0;
        $insertedLocations = 0;
        $updatedLocations  = 0;
        $insertedCameras   = 0;
        $skippedCameras    = 0;
        $missingCoords     = 0;
        $errors            = 0;

        while (($csvRow = fgetcsv($file)) !== false) {
            $row++;

            try {
                $data = array_combine($headers, $csvRow);

                if (empty($data['camera_name']) || empty($data['location_name'])) {
                    Log::warning("⚠️ [Row {$row}] Missing camera_name or location_name", $data);
                    continue;
                }

                $cameraName   = trim($data['camera_name']);
                $locationName = trim($data['location_name']);
                $areaName     = trim($data['area_name'] ?? '');
                $districtName = trim($data['district_name'] ?? '');
                $cityName     = trim($data['city_name'] ?? '');

                Log::info("➡️ [Row {$row}] Processing camera", [
                    'camera' => $cameraName,
                    'location' => $locationName
                ]);

                if (!isset($coordinates[$locationName])) {
                    $missingCoords++;
                    Log::warning("⚠️ [Row {$row}] Coordinates not found for location", [
                        'location' => $locationName
                    ]);
                }

                $latitude  = $coordinates[$locationName]['latitude']  ?? null;
                $longitude = $coordinates[$locationName]['longitude'] ?? null;

                /*
                |--------------------------------------------------------------------------
                | Lookup Area
                |--------------------------------------------------------------------------
                */
                $area = DB::table('lookup_areas')->where('name', $areaName)->first();

                if (!$area && $areaName) {
                    $areaId = DB::table('lookup_areas')->insertGetId([
                        'name' => $areaName,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'district_id_name' => $districtName,
                        'city_id_name' => $cityName,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    Log::info("🆕 Area inserted", [
                        'area' => $areaName,
                        'area_id' => $areaId
                    ]);
                } else {
                    $areaId = $area->id ?? null;
                }

                /*
                |--------------------------------------------------------------------------
                | Location
                |--------------------------------------------------------------------------
                */
                $location = DB::table('locations')->where('name', $locationName)->first();

                if (!$location) {
                    $locationId = DB::table('locations')->insertGetId([
                        'reference_location_id' => $locationName,
                        'name' => $locationName,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'district_id_name' => $districtName,
                        'city_id_name' => $cityName,
                        'area_id' => $areaId,
                        'area_id_name' => $areaName,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $insertedLocations++;
                    Log::info("🆕 Location inserted", [
                        'location' => $locationName,
                        'location_id' => $locationId
                    ]);
                } else {
                    $locationId = $location->id;

                    DB::table('locations')->where('id', $locationId)->update([
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'updated_at' => now(),
                    ]);

                    $updatedLocations++;
                    Log::info("♻️ Location updated", [
                        'location' => $locationName,
                        'location_id' => $locationId
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Camera
                |--------------------------------------------------------------------------
                */
                if (!DB::table('cameras')->where('name', $cameraName)->exists()) {
                    DB::table('cameras')->insert([
                        'reference_camera_id' => $data['reference_camera_id'] ?? $cameraName,
                        'name' => $cameraName,
                        'location_id' => $locationId,
                        'location_id_name' => $locationName,
                        'district_id_name' => $districtName,
                        'city_id_name' => $cityName,
                        'area_id' => $areaId,
                        'area_id_name' => $areaName,
                        'state_id' => 1,
                        'state_id_name' => 'Sindh',
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $insertedCameras++;
                    Log::info("📷 Camera inserted", [
                        'camera' => $cameraName
                    ]);
                } else {
                    $skippedCameras++;
                    Log::info("⏭️ Camera skipped (already exists)", [
                        'camera' => $cameraName
                    ]);
                }
            } catch (Throwable $e) {
                $errors++;
                Log::error("❌ [Row {$row}] Seeder failed", [
                    'error' => $e->getMessage(),
                    'row_data' => $csvRow
                ]);
            }
        }

        fclose($file);

        /*
        |--------------------------------------------------------------------------
        | 3️⃣ Summary
        |--------------------------------------------------------------------------
        */
        Log::info('✅ CameraLocationSeeder finished', [
            'rows_processed' => $row,
            'locations_inserted' => $insertedLocations,
            'locations_updated' => $updatedLocations,
            'cameras_inserted' => $insertedCameras,
            'cameras_skipped' => $skippedCameras,
            'missing_coordinates' => $missingCoords,
            'errors' => $errors,
        ]);
    }
}
