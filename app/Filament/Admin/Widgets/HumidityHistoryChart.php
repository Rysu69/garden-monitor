<?php

namespace App\Filament\Admin\Widgets;

use App\Models\HumidityLog;
use Filament\Widgets\ChartWidget;

class HumidityHistoryChart extends ChartWidget
{
    protected ?string $heading = 'Riwayat Kelembapan Tanah';

    protected ?string $pollingInterval = '5s';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $logs = HumidityLog::query()
            ->where('recorded_at', '>=', now('Asia/Jakarta')->subHours(24))
            ->orderBy('recorded_at')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Kelembaban Tanah (%)',
                    'data' => $logs->pluck('humidity_score')->values()->all(),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $logs->map(
                fn ($log) => $log->recorded_at->timezone('Asia/Jakarta')->format('H:i:s')
            )->values()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
