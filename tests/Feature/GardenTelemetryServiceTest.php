<?php

namespace Tests\Feature;

use App\Models\WateringSetting;
use App\Services\GardenTelemetryService;
use InvalidArgumentException;
use Tests\TestCase;

class GardenTelemetryServiceTest extends TestCase
{
    public function test_it_syncs_mode_thresholds_and_all_three_schedule_slots_to_firebase(): void
    {
        $reference = new class
        {
            public array $updated = [];

            public function update(array $values): void
            {
                $this->updated = $values;
            }
        };

        $database = new class($reference)
        {
            public function __construct(private object $reference) {}

            public function getReference(string $path): object
            {
                TestCase::assertSame('smart_farming/pengaturan_mode', $path);

                return $this->reference;
            }
        };

        app()->instance('firebase.database', $database);

        $setting = new WateringSetting([
            'min_humidity_threshold' => 42,
            'max_humidity_threshold' => 68,
            'watering_mode' => 'jadwal',
            'watering_schedules' => [
                ['start' => '06:00', 'end' => '06:15'],
                ['start' => '18:00', 'end' => '18:10'],
            ],
        ]);

        app(GardenTelemetryService::class)->syncSettings($setting);

        $this->assertSame([
            'batas_tanah_kering' => 42,
            'batas_tanah_basah' => 68,
            'mode_aktif' => 'jadwal',
            'jadwal_1' => ['mulai' => '06:00', 'selesai' => '06:15'],
            'jadwal_2' => ['mulai' => '18:00', 'selesai' => '18:10'],
            'jadwal_3' => ['mulai' => '', 'selesai' => ''],
        ], $reference->updated);
    }

    public function test_it_calculates_the_central_valve_from_both_branch_states(): void
    {
        $reference = new class
        {
            public array $updated = [];

            public function getValue(): array
            {
                return ['katup_cabang_1' => false, 'katup_cabang_2' => true];
            }

            public function update(array $values): void
            {
                $this->updated = $values;
            }
        };

        $database = new class($reference)
        {
            public function __construct(private object $reference) {}

            public function getReference(string $path): object
            {
                TestCase::assertSame('smart_farming/kontrol_katup', $path);

                return $this->reference;
            }
        };

        app()->instance('firebase.database', $database);

        app(GardenTelemetryService::class)->setValveState(1, true);

        $this->assertSame([
            'katup_cabang_1' => true,
            'katup_cabang_2' => true,
            'katup_pusat' => true,
        ], $reference->updated);
    }

    public function test_it_rejects_unknown_valve_branches(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(GardenTelemetryService::class)->setValveState(3, true);
    }
}
