<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\FeatureOperation;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FeatureSeeder extends Seeder
{
    /* public function run()
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate related tables
        DB::table('features')->truncate();
        DB::table('role_permissions')->truncate();

        // Enable foreign key checks back
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert base features
        $features = [
            ['name' => 'Dashboard'],
            ['name' => 'Violation'],
            ['name' => 'CRO'],
            ['name' => 'Challan List'],
            ['name' => 'Vehicle Verification'],
            ['name' => 'Setting'],
            ['name' => 'Wallboard'],
            ['name' => 'GIS Wallboard'],
            ['name' => 'User'],
            ['name' => 'Violation Type'],
            ['name' => 'Area'],
            ['name' => 'Location'],
            ['name' => 'Camera'],
        ];

        Feature::insert($features);

        // Get operation IDs dynamically
        $viewOperationId = FeatureOperation::where('name', 'View')->value('id');
        $createOperationId = FeatureOperation::where('name', 'Create')->value('id');
        $editOperationId = FeatureOperation::where('name', 'Edit')->value('id');
        $deleteOperationId = FeatureOperation::where('name', 'Delete')->value('id');

        // Get feature IDs dynamically
        $dashboardId = Feature::where('name', 'Dashboard')->value('id');
        $userId = Feature::where('name', 'User')->value('id');
        $reportsId = Feature::where('name', 'Violation')->value('id'); // Example mapping

        // Define role-based permissions
        $permissions = [
            // Admin (role_id = 1)
            ['role_id' => 1, 'feature_id' => $userId, 'operation_id' => $viewOperationId],
            ['role_id' => 1, 'feature_id' => $userId, 'operation_id' => $editOperationId],
            ['role_id' => 1, 'feature_id' => $reportsId, 'operation_id' => $viewOperationId],
            ['role_id' => 1, 'feature_id' => $dashboardId, 'operation_id' => $viewOperationId],

            // Super Admin (role_id = 5) — full CRUD on Dashboard
            ['role_id' => 5, 'feature_id' => $dashboardId, 'operation_id' => $viewOperationId],
            ['role_id' => 5, 'feature_id' => $dashboardId, 'operation_id' => $createOperationId],
            ['role_id' => 5, 'feature_id' => $dashboardId, 'operation_id' => $editOperationId],
            ['role_id' => 5, 'feature_id' => $dashboardId, 'operation_id' => $deleteOperationId],
        ];

        RolePermission::insert($permissions);

        // Optional log message
        echo "Features and Role Permissions seeded successfully!\n";
    } */

    public function run()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::disableForeignKeyConstraints();
        // Truncate related tables
        DB::table('features')->truncate();
        DB::table('role_permissions')->truncate();
         
        Schema::enableForeignKeyConstraints();

        // Insert all base features
        $features = [
            ['name' => 'Dashboard'],
            ['name' => 'Violation'],
            ['name' => 'CRO'],
            ['name' => 'Challan List'],
            ['name' => 'Vehicle Verification'],
            ['name' => 'CAD Arming'],
            ['name' => 'Setting'],
            ['name' => 'Wallboard'],
            ['name' => 'GIS Wallboard'],
            ['name' => 'User'],
            ['name' => 'User Role'],
            ['name' => 'Violation Type'],
            ['nam   e' => 'Area'],
            ['name' => 'Location'],
            ['name' => 'Camera'],
        ];

        Feature::insert($features);

        $viewOperationId = FeatureOperation::where('name', 'View')->value('id');
        $createOperationId = FeatureOperation::where('name', 'Create')->value('id');
        $editOperationId = FeatureOperation::where('name', 'Edit')->value('id');
        $deleteOperationId = FeatureOperation::where('name', 'Delete')->value('id');

        $allFeatureIds = Feature::pluck('id')->toArray();

        $adminPermissions = collect($allFeatureIds)->map(function ($featureId) use ($viewOperationId) {
            return [
                'role_id' => 1,
                'feature_id' => $featureId,
                'operation_id' => $viewOperationId,
            ];
        })->toArray();

        // Super Admin (role_id = 5): Full CRUD for all features
        $superAdminPermissions = [];
        foreach ($allFeatureIds as $featureId) {
            foreach ([$viewOperationId, $createOperationId, $editOperationId, $deleteOperationId] as $opId) {
                $superAdminPermissions[] = [
                    'role_id' => 5,
                    'feature_id' => $featureId,
                    'operation_id' => $opId,
                ];
            }
        }

        $allPermissions = array_merge($adminPermissions, $superAdminPermissions);
        RolePermission::insert($allPermissions);

        echo "Features and role permissions seeded successfully!\n";
    }
}
