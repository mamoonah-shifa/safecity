<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminConfig;
use App\Models\AdminConfigSection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Trunc;

class AdminConfigSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();
        DB::table('admin_config')->truncate();
        $general = AdminConfigSection::where('name', 'general_settings')->first();
        $email = AdminConfigSection::where('name', 'email_settings')->first();
        $security = AdminConfigSection::where('name', 'security_settings')->first();
        $notification = AdminConfigSection::where('name', 'notification_settings')->first();

        $configs = [
            [
                'key' => 'site_name',
                'value' => 'SafeCity Portal',
                'is_active' => true,
                'section_id' => $general?->id,
                'section_id_name' => 'General Settings'
            ],
            [
                'key' => 'support_email',
                'value' => 'support@safecity.com',
                'is_active' => true,
                'section_id' => $email?->id,
                'section_id_name' => 'Email Settings'
            ],
            [
                'key' => 'smtp_host',
                'value' => 'smtp.mailtrap.io',
                'is_active' => true,
                'section_id' => $email?->id,
                'section_id_name' => 'Email Settings'
            ],
            [
                'key' => 'password_min_length',
                'value' => '8',
                'is_active' => true,
                'section_id' => $security?->id,
                'section_id_name' => 'Security Settings'
            ],
            [
                'key' => 'enable_push_notifications',
                'value' => 'true',
                'is_active' => true,
                'section_id' => $notification?->id,
                'section_id_name' => 'Notification Settings'
            ],
        ];

        foreach ($configs as $config) {
            AdminConfig::updateOrCreate(
                ['key' => $config['key']],
                $config
            );
        }
    }
}
