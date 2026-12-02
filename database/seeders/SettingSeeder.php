<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'value' => 'PangaNyumba',
                'type' => 'string',
                'description' => 'Jina la mfumo.',
            ],

            [
                'key' => 'site_email',
                'value' => 'admin@panganyumba.test',
                'type' => 'string',
                'description' => 'Email ya mfumo.',
            ],

            [
                'key' => 'currency',
                'value' => 'TZS',
                'type' => 'string',
                'description' => 'Currency inayotumika.',
            ],

            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'description' => 'Washa/kuzima maintenance mode.',
            ],

            [
                'key' => 'allow_registration',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Ruhusu users kujisajili.',
            ],

            [
                'key' => 'default_property_status',
                'value' => 'available',
                'type' => 'string',
                'description' => 'Status ya default ya property mpya.',
            ],

            [
                'key' => 'notification_enabled',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Washa notifications za mfumo.',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                [
                    'key' => $setting['key'],
                ],
                $setting
            );
        }
    }
}