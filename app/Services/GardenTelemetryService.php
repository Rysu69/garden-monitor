<?php

namespace App\Services;

use App\Models\HumidityLog;
use App\Models\WateringSetting;
use Carbon\Carbon;
use InvalidArgumentException;
use Throwable;

class GardenTelemetryService
{
    public function getLiveTelemetry(): array
    {
        try {
            $database = app('firebase.database');

            $monitoring = $database->getReference('Monitoring')->getValue() ?? [];
            $kontrolKatup = $database->getReference('smart_farming/kontrol_katup')->getValue() ?? [];
            $pengaturanMode = $database->getReference('smart_farming/pengaturan_mode')->getValue() ?? [];

            $recordedAt = $this->parseFirebaseTimestamp($monitoring['last_update'] ?? null);
            $telemetryIsFresh = $recordedAt?->greaterThanOrEqualTo(now('Asia/Jakarta')->subSeconds(15)) ?? false;
            $lastSeen = $recordedAt
                ? $recordedAt->format('d M Y, H:i:s').' WIB'
                : '-';

            $humidity = (float) ($monitoring['kelembaban_tanah'] ?? 0);
            $debit1 = (float) ($monitoring['debit_cabang_1'] ?? 0);
            $debit2 = (float) ($monitoring['debit_cabang_2'] ?? 0);
            $katup1 = (bool) ($kontrolKatup['katup_cabang_1'] ?? false);
            $katup2 = (bool) ($kontrolKatup['katup_cabang_2'] ?? false);
            $katupPusat = (bool) ($kontrolKatup['katup_pusat'] ?? ($katup1 || $katup2));
            $modeAktif = (string) ($pengaturanMode['mode_aktif'] ?? 'manual');
            $modeAktif = $modeAktif === 'auto' ? 'otomatis' : $modeAktif;

            // Catat ke riwayat hanya jika timestamp dari sensor valid & masih dalam 24 jam terakhir
            if ($recordedAt && $recordedAt->greaterThanOrEqualTo(now('Asia/Jakarta')->subHours(24))) {
                HumidityLog::firstOrCreate(
                    ['recorded_at' => $recordedAt],
                    [
                        'valve_number' => 1,
                        'humidity_score' => $humidity,
                        'pump_active' => $katupPusat,
                        'flow_rate' => $debit1 + $debit2,
                        'trigger_source' => 'sensor',
                    ]
                );
            }

            return [
                'connected' => true,
                'humidity' => $humidity,
                'last_seen' => $lastSeen,
                'katup_pusat' => $katupPusat,
                'mode_aktif' => $modeAktif,
                'batas_tanah_kering' => (int) ($pengaturanMode['batas_tanah_kering'] ?? 30),
                'batas_tanah_basah' => (int) ($pengaturanMode['batas_tanah_basah'] ?? 70),
                'cabang_1' => [
                    'debit' => $debit1,
                    'online' => $telemetryIsFresh && (bool) ($monitoring['master_online'] ?? $monitoring['slave1_online'] ?? false),
                    'katup_aktif' => $katup1,
                ],
                'cabang_2' => [
                    'debit' => $debit2,
                    'online' => $telemetryIsFresh && (bool) ($monitoring['slave2_online'] ?? false),
                    'katup_aktif' => $katup2,
                ],
            ];
        } catch (Throwable $e) {
            return [
                'connected' => false,
                'error' => $e->getMessage(),
                'humidity' => 0.0,
                'last_seen' => 'Offline / Gagal terhubung',
                'katup_pusat' => false,
                'mode_aktif' => 'manual',
                'batas_tanah_kering' => 30,
                'batas_tanah_basah' => 70,
                'cabang_1' => [
                    'debit' => 0.0,
                    'online' => false,
                    'katup_aktif' => false,
                ],
                'cabang_2' => [
                    'debit' => 0.0,
                    'online' => false,
                    'katup_aktif' => false,
                ],
            ];
        }
    }

    public function syncSettings(WateringSetting $setting): void
    {
        $schedules = $setting->watering_schedules ?? [];
        $firebaseSchedules = [];

        for ($index = 0; $index < 3; $index++) {
            $schedule = $schedules[$index] ?? [];
            $number = $index + 1;
            $firebaseSchedules["jadwal_{$number}"] = [
                'mulai' => (string) ($schedule['start'] ?? ''),
                'selesai' => (string) ($schedule['end'] ?? ''),
            ];
        }

        app('firebase.database')
            ->getReference('smart_farming/pengaturan_mode')
            ->update([
                'batas_tanah_kering' => (int) $setting->min_humidity_threshold,
                'batas_tanah_basah' => (int) $setting->max_humidity_threshold,
                'mode_aktif' => $setting->watering_mode,
            ] + $firebaseSchedules);
    }

    public function setValveState(int $cabang, bool $open): void
    {
        if (! in_array($cabang, [1, 2], true)) {
            throw new InvalidArgumentException('Nomor cabang valve harus 1 atau 2.');
        }

        $database = app('firebase.database');
        $katupRef = $database->getReference('smart_farming/kontrol_katup');
        $current = $katupRef->getValue() ?? [];

        $c1 = $cabang === 1 ? $open : (bool) ($current['katup_cabang_1'] ?? false);
        $c2 = $cabang === 2 ? $open : (bool) ($current['katup_cabang_2'] ?? false);
        $pusat = $c1 || $c2;

        $katupRef->update([
            'katup_cabang_1' => $c1,
            'katup_cabang_2' => $c2,
            'katup_pusat' => $pusat,
        ]);
    }

    public function closeAllValves(): void
    {
        app('firebase.database')
            ->getReference('smart_farming/kontrol_katup')
            ->update([
                'katup_cabang_1' => false,
                'katup_cabang_2' => false,
                'katup_pusat' => false,
            ]);
    }

    protected function parseFirebaseTimestamp(mixed $timestamp): ?Carbon
    {
        if (! is_numeric($timestamp) || (int) $timestamp <= 0) {
            return null;
        }

        $value = (int) $timestamp;

        if ($value > 9999999999) {
            $value = (int) floor($value / 1000);
        }

        return Carbon::createFromTimestamp($value, 'Asia/Jakarta');
    }
}
