<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'auto_publish_enabled',
                'value' => 'false',
                'type' => 'boolean',
                'description' => 'Enable automatic publishing of approved messages',
            ],
            [
                'key' => 'auto_publish_interval',
                'value' => '30',
                'type' => 'integer',
                'description' => 'Interval in minutes to check for new messages to auto-publish',
            ],
            [
                'key' => 'max_publish_per_run',
                'value' => '10',
                'type' => 'integer',
                'description' => 'Maximum number of messages to publish in one auto-publish run',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
