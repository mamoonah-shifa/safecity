<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;

use App\Models\Feature;
use App\Models\FeatureOperation;
use App\Models\RolePermission;
use App\Models\Role;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();
        // Truncate tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('role_permissions')->truncate();
        DB::table('features')->truncate();
        DB::table('feature_operations')->truncate();
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        //Seed FeatureOperations
        $operations = [
            ['id' => 1, 'name' => 'View'],
            ['id' => 2, 'name' => 'Create'],
            ['id' => 3, 'name' => 'Edit'],
            ['id' => 4, 'name' => 'Delete'],
        ];

        foreach ($operations as $op) {
            FeatureOperation::updateOrCreate(
                ['id' => $op['id']],
                ['name' => $op['name']]
            );
        }

        //Seed Features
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
            ['name' => 'Area'],
            ['name' => 'Location'],
            ['name' => 'Camera'],
        ];

        Feature::insert($features);

        //Seed Roles
        DB::unprepared(file_get_contents(base_path('database/sql/user_roles.sql')));

        //Seed RolePermissions
        $viewOperationId   = FeatureOperation::where('name', 'View')->value('id');
        $createOperationId = FeatureOperation::where('name', 'Create')->value('id');
        $editOperationId   = FeatureOperation::where('name', 'Edit')->value('id');
        $deleteOperationId = FeatureOperation::where('name', 'Delete')->value('id');

        $allFeatureIds = Feature::pluck('id')->toArray();

        $superAdminPermissions = [];
        foreach ($allFeatureIds as $featureId) {
            foreach ([$viewOperationId, $createOperationId, $editOperationId, $deleteOperationId] as $opId) {
                $superAdminPermissions[] = [
                    'role_id' => 1,
                    'feature_id' => $featureId,
                    'operation_id' => $opId,
                ];
            }
        }

        $allPermissions = $superAdminPermissions;
        RolePermission::insert($allPermissions);

        Model::reguard();

        $this->command->info("Master seeder completed successfully!");
    }
}
