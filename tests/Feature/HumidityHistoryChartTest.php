<?php

namespace Tests\Feature;

use App\Filament\Admin\Widgets\HumidityHistoryChart;
use App\Models\HumidityLog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class HumidityHistoryChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_chart_labels_logged_firebase_time_without_reapplying_wib_offset(): void
    {
        $this->travelTo(Carbon::parse('2026-12-23 21:10:00', 'Asia/Jakarta'));

        HumidityLog::query()->create([
            'humidity_score' => 75,
            'pump_active' => false,
            'trigger_source' => 'sensor',
            'recorded_at' => Carbon::parse('2026-12-23 20:57:26', 'Asia/Jakarta'),
        ]);

        $chart = (new ReflectionClass(HumidityHistoryChart::class))->newInstanceWithoutConstructor();
        $getData = new ReflectionMethod(HumidityHistoryChart::class, 'getData');

        $data = $getData->invoke($chart);

        $this->assertSame(['20:57:26'], $data['labels']);
    }

    public function test_polling_refreshes_chart_data_after_a_new_humidity_log_is_recorded(): void
    {
        $this->travelTo(Carbon::parse('2026-12-23 21:10:00', 'Asia/Jakarta'));

        $component = Livewire::test(HumidityHistoryChart::class);
        $initialChecksum = $component->get('dataChecksum');

        HumidityLog::query()->create([
            'humidity_score' => 80,
            'pump_active' => false,
            'trigger_source' => 'sensor',
            'recorded_at' => Carbon::parse('2026-12-23 21:09:00', 'Asia/Jakarta'),
        ]);

        $component->call('updateChartData');

        $this->assertNotSame($initialChecksum, $component->get('dataChecksum'));
    }
}
