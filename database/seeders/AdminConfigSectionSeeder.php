<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminConfigSection;

class AdminConfigSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'name' => 'general_settings',
                'label' => 'General Settings',
                'is_active' => true,
            ],
            [
                'name' => 'email_settings',
                'label' => 'Email Settings',
                'is_active' => true,
            ],
            [
                'name' => 'security_settings',
                'label' => 'Security Settings',
                'is_active' => true,
            ],
            [
                'name' => 'notification_settings',
                'label' => 'Notification Settings',
                'is_active' => true,
            ],
        ];

        foreach ($sections as $section) {
            AdminConfigSection::updateOrCreate(
                ['name' => $section['name']],
                $section
            );
        }
    }
}
