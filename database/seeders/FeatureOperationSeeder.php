<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use App\Models\FeatureOperation;

class FeatureOperationSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();

        // Disable FK checks temporarily
        Schema::disableForeignKeyConstraints();

        DB::table('feature_operations')->truncate();

        // Enable FK checks
        Schema::enableForeignKeyConstraints();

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

        Model::reguard();
    }
}