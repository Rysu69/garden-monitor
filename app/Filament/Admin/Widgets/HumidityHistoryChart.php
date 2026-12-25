<?php

namespace App\Filament\Admin\Widgets;

use App\Models\HumidityLog;
use Filament\Support\Components\Attributes\Exposed;
use Filament\Widgets\ChartWidget;

class HumidityHistoryChart extends ChartWidget
{
    protected ?string $heading = 'Riwayat Kelembapan Tanah';

    protected ?string $description = 'Perubahan kelembapan dalam 24 jam terakhir';

    protected ?string $pollingInterval = '5s';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    #[Exposed]
    public function updateChartData(): void
    {
        $this->cachedData = null;

        parent::updateChartData();
    }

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
                    'backgroundColor' => 'rgba(16, 185, 129, 0.10)',
                    'fill' => true,
                    'tension' => 0.35,
                    'borderWidth' => 2.5,
                    'pointRadius' => 2,
                    'pointHoverRadius' => 5,
                    'pointHitRadius' => 10,
                    'pointBackgroundColor' => '#10b981',
                    'pointBorderColor' => '#ffffff',
                ],
            ],
            'labels' => $logs->map(
                fn ($log) => $log->recorded_at->format('H:i:s')
            )->values()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'interaction' => [
                'mode' => 'index',
                'intersect' => false,
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'displayColors' => false,
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'autoSkip' => true,
                        'maxTicksLimit' => 8,
                        'maxRotation' => 0,
                    ],
                ],
                'y' => [
                    'min' => 0,
                    'max' => 100,
                    'ticks' => [
                        'stepSize' => 20,
                    ],
                    'title' => [
                        'display' => true,
                        'text' => 'Kelembapan (%)',
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
