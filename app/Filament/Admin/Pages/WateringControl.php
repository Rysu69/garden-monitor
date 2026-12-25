<?php

namespace App\Filament\Admin\Pages;

use App\Models\WateringSetting;
use App\Services\GardenTelemetryService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

/**
 * @property-read Schema $form
 */
class WateringControl extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'Pengaturan Penyiraman';

    protected static ?string $title = 'Setting Penyiraman Otomatis';

    protected string $view = 'filament.admin.pages.watering-control';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = WateringSetting::firstOrCreate(
            ['id' => 1],
            [
                'crop_name' => 'Kebun Utama',
                'watering_interval_hours' => 12,
                'min_humidity_threshold' => 45,
                'max_humidity_threshold' => 70,
                'pump_duration_seconds' => 15,
                'auto_mode' => false,
                'watering_mode' => 'manual',
                'watering_schedules' => [],
            ]
        );

        $state = [
            'crop_name' => $setting->crop_name,
            'min_humidity_threshold' => $setting->min_humidity_threshold,
            'max_humidity_threshold' => $setting->max_humidity_threshold ?? 70,
            'watering_mode' => $setting->watering_mode ?: ($setting->auto_mode ? 'otomatis' : 'manual'),
        ];

        $schedules = $setting->watering_schedules ?? [];

        for ($index = 0; $index < 3; $index++) {
            $state['schedule_'.($index + 1).'_start'] = $schedules[$index]['start'] ?? '';
            $state['schedule_'.($index + 1).'_end'] = $schedules[$index]['end'] ?? '';
        }

        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengaturan Zona, Mode & Batas Kelembapan Tanah')
                    ->schema([
                        TextInput::make('crop_name')
                            ->label('Nama Tanaman / Zona')
                            ->required()
                            ->maxLength(100)
                            ->columnSpanFull(),

                        TextInput::make('min_humidity_threshold')
                            ->label('Batas Tanah Kering (Minimum)')
                            ->helperText('Mode AUTO mulai menyiram saat kelembapan tanah mencapai atau turun di bawah nilai ini.')
                            ->numeric()
                            ->minValue(5)
                            ->maxValue(90)
                            ->suffix('%')
                            ->required(),

                        TextInput::make('max_humidity_threshold')
                            ->label('Batas Tanah Basah (Maksimum)')
                            ->helperText('Mode AUTO berhenti menyiram saat kelembapan mencapai atau melebihi nilai ini.')
                            ->numeric()
                            ->minValue(10)
                            ->maxValue(95)
                            ->gt('min_humidity_threshold')
                            ->validationMessages([
                                'gt' => 'Batas maksimum harus lebih besar dari batas tanah kering.',
                            ])
                            ->suffix('%')
                            ->required(),

                        Select::make('watering_mode')
                            ->label('Mode Penyiraman')
                            ->options([
                                'manual' => 'Manual',
                                'otomatis' => 'Otomatis (AUTO)',
                                'jadwal' => 'Jadwal',
                            ])
                            ->default('manual')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Jadwal Penyiraman')
                    ->description('Jadwal hanya digunakan pada mode Jadwal. Kedua cabang valve aktif bersama selama waktu yang dipilih.')
                    ->schema([
                        TextInput::make('schedule_1_start')->label('Jadwal 1 — Mulai')->placeholder('HH:MM')->maxLength(5),
                        TextInput::make('schedule_1_end')->label('Jadwal 1 — Selesai')->placeholder('HH:MM')->maxLength(5),
                        TextInput::make('schedule_2_start')->label('Jadwal 2 — Mulai')->placeholder('HH:MM')->maxLength(5),
                        TextInput::make('schedule_2_end')->label('Jadwal 2 — Selesai')->placeholder('HH:MM')->maxLength(5),
                        TextInput::make('schedule_3_start')->label('Jadwal 3 — Mulai')->placeholder('HH:MM')->maxLength(5),
                        TextInput::make('schedule_3_end')->label('Jadwal 3 — Selesai')->placeholder('HH:MM')->maxLength(5),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(GardenTelemetryService $telemetry): void
    {
        $state = $this->form->getState();
        $schedules = [];

        for ($index = 1; $index <= 3; $index++) {
            $start = trim((string) ($state["schedule_{$index}_start"] ?? ''));
            $end = trim((string) ($state["schedule_{$index}_end"] ?? ''));

            if (($start === '') !== ($end === '')) {
                throw ValidationException::withMessages([
                    "data.schedule_{$index}_start" => "Jadwal {$index} harus mengisi waktu mulai dan selesai.",
                ]);
            }

            if ($start === '') {
                continue;
            }

            foreach ([$start, $end] as $time) {
                $parsed = \DateTimeImmutable::createFromFormat('!H:i', $time);

                if (! $parsed || $parsed->format('H:i') !== $time) {
                    throw ValidationException::withMessages([
                        "data.schedule_{$index}_start" => 'Waktu jadwal harus menggunakan format 24 jam HH:MM.',
                    ]);
                }
            }

            if ($start === $end) {
                throw ValidationException::withMessages([
                    "data.schedule_{$index}_end" => "Waktu mulai dan selesai jadwal {$index} tidak boleh sama.",
                ]);
            }

            $schedules[] = ['start' => $start, 'end' => $end];
        }

        if ($state['watering_mode'] === 'jadwal' && $schedules === []) {
            throw ValidationException::withMessages([
                'data.schedule_1_start' => 'Isi setidaknya satu jadwal untuk menggunakan mode Jadwal.',
            ]);
        }

        $setting = WateringSetting::firstOrCreate(['id' => 1]);
        $setting->update([
            'crop_name' => $state['crop_name'],
            'min_humidity_threshold' => $state['min_humidity_threshold'],
            'max_humidity_threshold' => $state['max_humidity_threshold'],
            'watering_mode' => $state['watering_mode'],
            'watering_schedules' => $schedules,
            'auto_mode' => $state['watering_mode'] === 'otomatis',
        ]);

        $telemetry->syncSettings($setting);

        Notification::make()
            ->title('Pengaturan telah disimpan')
            ->body("Zona: {$setting->crop_name} • Batas kelembapan: {$setting->min_humidity_threshold}%–{$setting->max_humidity_threshold}% • Mode: ".strtoupper($setting->watering_mode))
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('openCabang1')
                ->label('Buka valve 1')
                ->icon('heroicon-o-play')
                ->color('info')
                ->visible(fn (): bool => ($this->data['watering_mode'] ?? 'manual') === 'manual')
                ->action(function (GardenTelemetryService $telemetry): void {
                    $telemetry->setValveState(1, true);

                    Notification::make()
                        ->title('Valve Cabang 1 & valve Pusat dibuka')
                        ->success()
                        ->send();
                }),

            Action::make('openCabang2')
                ->label('Buka valve 2')
                ->icon('heroicon-o-play')
                ->color('success')
                ->visible(fn (): bool => ($this->data['watering_mode'] ?? 'manual') === 'manual')
                ->action(function (GardenTelemetryService $telemetry): void {
                    $telemetry->setValveState(2, true);

                    Notification::make()
                        ->title('Valve Cabang 2 & valve Pusat dibuka')
                        ->success()
                        ->send();
                }),

            Action::make('closeAll')
                ->label('Tutup Semua valve')
                ->icon('heroicon-o-stop')
                ->color('danger')
                ->visible(fn (): bool => ($this->data['watering_mode'] ?? 'manual') === 'manual')
                ->action(function (GardenTelemetryService $telemetry): void {
                    $telemetry->closeAllValves();

                    Notification::make()
                        ->title('Semua katup ditutup (OFF)')
                        ->warning()
                        ->send();
                }),
        ];
    }
}
