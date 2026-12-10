<?php

namespace App\Filament\Admin\Widgets;

use App\Models\WateringSetting;
use App\Services\GardenTelemetryService;
use Filament\Widgets\Widget;

class LiveHumidityWidget extends Widget
{
    protected string $view = 'filament.admin.widgets.live-humidity-widget';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public function getViewData(): array
    {
        $telemetry = app(GardenTelemetryService::class)->getLiveTelemetry();

        $setting = WateringSetting::firstOrCreate(
            ['id' => 1],
            ['crop_name' => 'Kebun Utama']
        );

        return [
            'telemetry' => $telemetry,
            'setting' => $setting,
        ];
    }
}
