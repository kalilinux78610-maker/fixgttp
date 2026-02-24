<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default theme = black (or dark)
        Setting::firstOrCreate(
            ['key' => 'theme_color'],
            ['value' => 'dark']
        );
    }
}