<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['setting_key' => 'organization_name', 'setting_value' => 'الجمعية التعاونية للعناية بالمساجد'],
            ['setting_key' => 'notification_email', 'setting_value' => 'notifications@mosques-care.sa'],
            ['setting_key' => 'wordpress_url', 'setting_value' => 'https://mosques-care.sa'],
            ['setting_key' => 'max_image_size_mb', 'setting_value' => '5'],
        ];

        foreach ($settings as $s) {
            Setting::firstOrCreate(
                ['setting_key' => $s['setting_key']],
                ['setting_value' => $s['setting_value']]
            );
        }
    }
}
