<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Carga los ajustes por defecto (config/landing.php) sin pisar los existentes.
     */
    public function run(): void
    {
        foreach (config('landing.settings') as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
