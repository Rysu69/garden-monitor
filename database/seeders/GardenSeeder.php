<?php

namespace Database\Seeders;

use App\Models\HumidityLog;
use App\Models\WateringSetting;
use Illuminate\Database\Seeder;

class GardenSeeder extends Seeder
{
    public function run(): void
    {
        WateringSetting::updateOrCreate(
            ['id' => 1],
            [
                'crop_name' => 'Zona 1 (Valve 1)',
                'watering_interval_hours' => 12,
                'min_humidity_threshold' => 45,
                'pump_duration_seconds' => 15,
                'auto_mode' => true,
                'watering_mode' => 'otomatis',
            ]
        );

        WateringSetting::updateOrCreate(
            ['id' => 2],
            [
                'crop_name' => 'Zona 2 (Valve 2)',
                'watering_interval_hours' => 12,
                'min_humidity_threshold' => 45,
                'pump_duration_seconds' => 15,
                'auto_mode' => true,
                'watering_mode' => 'otomatis',
            ]
        );

        HumidityLog::truncate();

        for ($i = 23; $i >= 0; $i--) {
            $timestamp = now()->subHours($i);

            // Valve 1 curve
            $v1Humidity = round(58 + sin($i / 3) * 12, 1);
            $v1Watering = $v1Humidity < 48;

            HumidityLog::create([
                'valve_number' => 1,
                'humidity_score' => $v1Humidity,
                'pump_active' => $v1Watering,
                'flow_rate' => $v1Watering ? 2.1 : 0.0,
                'trigger_source' => $v1Watering ? 'threshold' : 'scheduled',
                'recorded_at' => $timestamp,
            ]);

            // Valve 2 curve (slightly different soil moisture profile)
            $v2Humidity = round(63 + cos($i / 3.5) * 11, 1);
            $v2Watering = $v2Humidity < 53;

            HumidityLog::create([
                'valve_number' => 2,
                'humidity_score' => $v2Humidity,
                'pump_active' => $v2Watering,
                'flow_rate' => $v2Watering ? 2.0 : 0.0,
                'trigger_source' => $v2Watering ? 'threshold' : 'scheduled',
                'recorded_at' => $timestamp,
            ]);
        }
    }
}
