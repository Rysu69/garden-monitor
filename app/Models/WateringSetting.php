<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WateringSetting extends Model
{
    protected $fillable = [
        'crop_name',
        'watering_interval_hours',
        'min_humidity_threshold',
        'max_humidity_threshold',
        'pump_duration_seconds',
        'auto_mode',
        'watering_mode',
        'watering_schedules',
        'last_watered_at',
    ];

    protected $casts = [
        'watering_interval_hours' => 'integer',
        'min_humidity_threshold' => 'integer',
        'max_humidity_threshold' => 'integer',
        'pump_duration_seconds' => 'integer',
        'auto_mode' => 'boolean',
        'watering_schedules' => 'array',
        'last_watered_at' => 'datetime',
    ];
}
