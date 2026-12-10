<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HumidityLog extends Model
{
    protected $fillable = [
        'valve_number',
        'humidity_score',
        'pump_active',
        'flow_rate',
        'trigger_source',
        'recorded_at',
    ];

    protected $casts = [
        'valve_number' => 'integer',
        'humidity_score' => 'float',
        'pump_active' => 'boolean',
        'flow_rate' => 'float',
        'recorded_at' => 'datetime',
    ];
}
