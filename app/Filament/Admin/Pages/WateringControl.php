<?php

namespace App\Filament\Admin\Pages;

use App\Models\WateringSetting;
use App\Services\GardenTelemetryService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * @property-read Schema $form
 */
class WateringControl extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-adjustments-horizontal';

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
            ]
        );

        $this->form->fill([
            'crop_name' => $setting->crop_name,
            'min_humidity_threshold' => $setting->min_humidity_threshold,
            'max_humidity_threshold' => $setting->max_humidity_threshold ?? 70,
            'auto_mode' => $setting->auto_mode,
        ]);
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
                            ->helperText('Pompa akan menyala jika kelembapan tanah di bawah nilai ini.')
                            ->numeric()
                            ->minValue(5)
                            ->maxValue(90)
                            ->suffix('%')
                            ->required(),

                        TextInput::make('max_humidity_threshold')
                            ->label('Batas Tanah Basah (Maksimum)')
                            ->helperText('Pompa tidak akan menyala jika kelembapan tanah di atas nilai ini.')
                            ->numeric()
                            ->minValue(10)
                            ->maxValue(95)
                            ->gt('min_humidity_threshold')
                            ->validationMessages([
                                'gt' => 'Batas maksimum harus lebih besar dari batas tanah kering.',
                            ])
                            ->suffix('%')
                            ->required(),

                        Toggle::make('auto_mode')
                            ->label('Mode Otomatis (AUTO)')
                            ->helperText('nyalakan pompa secara otomatis.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(GardenTelemetryService $telemetry): void
    {
        $state =$this->form->getState();

        $setting = WateringSetting::firstOrCreate(['id' => 1]);$setting->update([
            'crop_name' => $state['crop_name'],
            'min_humidity_threshold' => $state['min_humidity_threshold'],
            'max_humidity_threshold' => $state['max_humidity_threshold'],
            'auto_mode' => $state['auto_mode'],
        ]);

        $telemetry->syncSettings($setting);

        Notification::make()
            ->title('Pengaturan telah disimpan')
            ->body("Zona: {$setting->crop_name} • Batas tanah kering: {$setting->min_humidity_threshold}\% • Mode: " . ($setting->auto_mode ? 'AUTO' : 'MANUAL'))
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
                ->action(function (GardenTelemetryService $telemetry): void {$telemetry->setValveState(1, true);

                    Notification::make()
                        ->title('Valve Cabang 1 & valve Pusat dibuka')
                        ->success()
                        ->send();
                }),

            Action::make('openCabang2')
                ->label('Buka valve 2')
                ->icon('heroicon-o-play')
                ->color('success')
                ->action(function (GardenTelemetryService $telemetry): void {$telemetry->setValveState(2, true);

                    Notification::make()
                        ->title('Valve Cabang 2 & valve Pusat dibuka')
                        ->success()
                        ->send();
                }),

            Action::make('closeAll')
                ->label('Tutup Semua valve')
                ->icon('heroicon-o-stop')
                ->color('danger')
                ->action(function (GardenTelemetryService $telemetry): void {$telemetry->closeAllValves();

                    Notification::make()
                        ->title('Semua katup ditutup (OFF)')
                        ->warning()
                        ->send();
                }),
        ];
    }
}
