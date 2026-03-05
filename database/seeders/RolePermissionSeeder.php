<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RolePermission;
use App\Models\Feature;
use App\Models\FeatureOperation;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Check roles exist first
        $adminRole = Role::find(1);
        $superAdminRole = Role::find(5);

        if (!$adminRole || !$superAdminRole) {
            $this->command->info('Roles not found! Run UserRoleSeeder first.');
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return;
        }

        // Get or create operations
        $viewOperation   = FeatureOperation::firstOrCreate(['name' => 'View'])->id;
        $createOperation = FeatureOperation::firstOrCreate(['name' => 'Create'])->id;
        $editOperation   = FeatureOperation::firstOrCreate(['name' => 'Edit'])->id;
        $deleteOperation = FeatureOperation::firstOrCreate(['name' => 'Delete'])->id;

        // Get or create features
        $usersFeature     = Feature::firstOrCreate(['name' => 'User'])->id;
        $violationFeature = Feature::firstOrCreate(['name' => 'Violation'])->id;
        $dashboardFeature = Feature::firstOrCreate(['name' => 'Dashboard'])->id;

        // Define permissions
        $permissions = [
            // Admin permissions
            ['role_id' => 1, 'feature_id' => $usersFeature, 'operation_id' => $viewOperation],
            ['role_id' => 1, 'feature_id' => $usersFeature, 'operation_id' => $editOperation],
            ['role_id' => 1, 'feature_id' => $violationFeature, 'operation_id' => $viewOperation],
            ['role_id' => 1, 'feature_id' => $dashboardFeature, 'operation_id' => $viewOperation],

            // Super Admin permissions
            ['role_id' => 5, 'feature_id' => $dashboardFeature, 'operation_id' => $viewOperation],
            ['role_id' => 5, 'feature_id' => $dashboardFeature, 'operation_id' => $createOperation],
            ['role_id' => 5, 'feature_id' => $dashboardFeature, 'operation_id' => $editOperation],
            ['role_id' => 5, 'feature_id' => $dashboardFeature, 'operation_id' => $deleteOperation],
        ];

        // Insert or update permissions safely
        foreach ($permissions as $perm) {
            RolePermission::updateOrCreate(
                [
                    'role_id' => $perm['role_id'],
                    'feature_id' => $perm['feature_id'],
                    'operation_id' => $perm['operation_id'],
                ],
                []
            );
        }

        $this->command->info('Role permissions seeded successfully!');

        //Re-enable foreign key checks after seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}