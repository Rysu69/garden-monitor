<x-filament-widgets::widget>
    <x-filament::section>
        @php
            $humidity = (float) ($telemetry['humidity'] ?? 0);
            $threshold = (int) ($telemetry['batas_tanah_kering'] ?? ($setting?->min_humidity_threshold ?? 30));
            $maxHumidity = (int) ($setting?->max_humidity_threshold ?? 70);

            $status = $humidity < $threshold ? 'Kering' : ($humidity >= $maxHumidity ? 'Basah' : 'Optimal');
            $statusColor = $status === 'Kering' ? 'danger' : ($status === 'Basah' ? 'info' : 'success');

            $katupPusat = (bool) ($telemetry['katup_pusat'] ?? false);
            $modeAktif = strtolower((string) ($telemetry['mode_aktif'] ?? 'manual'));
            $isAuto = in_array($modeAktif, ['auto', 'otomatis', '1', 'true'], true);

            $c1 = $telemetry['cabang_1'] ?? ['debit' => 0, 'online' => false, 'katup_aktif' => false];
            $c2 = $telemetry['cabang_2'] ?? ['debit' => 0, 'online' => false, 'katup_aktif' => false];
        @endphp

        <div wire:poll.5s style="display: flex; flex-direction: column; gap: 1.25rem;">
            {{-- Header & Status Utama --}}
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(156, 163, 175, 0.2);">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.625rem; flex-wrap: wrap;">
                        <h2 style="font-size: 1.125rem; font-weight: 600; margin: 0;">
                            {{ $setting?->crop_name ?? 'Monitor Kebun' }} — Data Telemetry Tanah
                        </h2>

                        @if($telemetry['connected'] ?? false)
                            <x-filament::badge color="success">
                                Firebase Terhubung
                            </x-filament::badge>
                        @else
                            <x-filament::badge color="danger">
                                Firebase Terputus
                            </x-filament::badge>
                        @endif
                    </div>

                    <p style="margin: 0.25rem 0 0; font-size: 0.875rem; opacity: 0.75;">
                        Batas Tanah Kering: <strong>{{ $threshold }}%</strong> •
                        Updated: {{ $telemetry['last_seen'] }}
                    </p>
                </div>

                {{-- 3 Metrik Utama --}}
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <div style="border: 1px solid rgba(156, 163, 175, 0.25); border-radius: 0.75rem; padding: 0.75rem 1rem;">
                        <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7;">
                            Kelembaban Tanah
                        </div>
                        <div style="margin-top: 0.375rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="font-size: 1.5rem; font-weight: 700; line-height: 1; color: #10b981;">
                                {{ number_format($humidity, 1) }}%
                            </span>
                            <x-filament::badge :color="$statusColor">
                                {{ $status }}
                            </x-filament::badge>
                        </div>
                    </div>

                    <div style="border: 1px solid rgba(156, 163, 175, 0.25); border-radius: 0.75rem; padding: 0.75rem 1rem;">
                        <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7;">
                            Valve Pusat
                        </div>
                        <div style="margin-top: 0.5rem;">
                            @if($katupPusat)
                                <x-filament::badge color="info" icon="heroicon-m-bolt">
                                    TERBUKA (ON)
                                </x-filament::badge>
                            @else
                                <x-filament::badge color="gray">
                                    TERTUTUP (OFF)
                                </x-filament::badge>
                            @endif
                        </div>
                    </div>

                    <div style="border: 1px solid rgba(156, 163, 175, 0.25); border-radius: 0.75rem; padding: 0.75rem 1rem;">
                        <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7;">
                            Mode Penyiraman
                        </div>
                        <div style="margin-top: 0.5rem;">
                            <x-filament::badge :color="$isAuto ? 'success' : 'warning'">
                                {{ strtoupper($modeAktif) }}
                            </x-filament::badge>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Split Cabang 1 & Cabang 2 --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.25rem;">
                {{-- CABANG 1 --}}
                <div style="border: 1px solid rgba(156, 163, 175, 0.25); border-radius: 0.875rem; padding: 1.125rem; display: flex; flex-direction: column; gap: 1rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;">
                        <h3 style="font-size: 1rem; font-weight: 600; margin: 0; color: #38bdf8;">
                            Cabang 1
                        </h3>

                        <x-filament::badge :color="$c1['online'] ? 'success' : 'danger'">
                            {{ $c1['online'] ? 'SLAVE 1 ONLINE' : 'SLAVE 1 OFFLINE' }}
                        </x-filament::badge>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 0.75rem;">
                        <div style="border: 1px solid rgba(156, 163, 175, 0.2); border-radius: 0.75rem; padding: 0.875rem;">
                            <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7;">
                                Status Valve 1
                            </div>
                            <div style="margin-top: 0.625rem;">
                                @if($c1['katup_aktif'])
                                    <x-filament::badge color="info" icon="heroicon-m-bolt">
                                        PENYIRAMAN (ON)
                                    </x-filament::badge>
                                @else
                                    <x-filament::badge color="gray">
                                        STANDBY (OFF)
                                    </x-filament::badge>
                                @endif
                            </div>
                        </div>

                        <div style="border: 1px solid rgba(156, 163, 175, 0.2); border-radius: 0.75rem; padding: 0.875rem;">
                            <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7;">
                                Debit Cabang 1
                            </div>
                            <div style="margin-top: 0.5rem; display: flex; align-items: baseline; gap: 0.375rem;">
                                <span style="font-size: 1.5rem; font-weight: 700; line-height: 1; color: #38bdf8;">
                                    {{ number_format($c1['debit'], 1) }}
                                </span>
                                <span style="font-size: 0.8rem; font-weight: 500; opacity: 0.75;">L/mnt</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CABANG 2 --}}
                <div style="border: 1px solid rgba(156, 163, 175, 0.25); border-radius: 0.875rem; padding: 1.125rem; display: flex; flex-direction: column; gap: 1rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;">
                        <h3 style="font-size: 1rem; font-weight: 600; margin: 0; color: #34d399;">
                            Cabang 2
                        </h3>

                        <x-filament::badge :color="$c2['online'] ? 'success' : 'danger'">
                            {{ $c2['online'] ? 'SLAVE 2 ONLINE' : 'SLAVE 2 OFFLINE' }}
                        </x-filament::badge>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 0.75rem;">
                        <div style="border: 1px solid rgba(156, 163, 175, 0.2); border-radius: 0.75rem; padding: 0.875rem;">
                            <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7;">
                                Status Valve 2
                            </div>
                            <div style="margin-top: 0.625rem;">
                                @if($c2['katup_aktif'])
                                    <x-filament::badge color="info" icon="heroicon-m-bolt">
                                        PENYIRAMAN (ON)
                                    </x-filament::badge>
                                @else
                                    <x-filament::badge color="gray">
                                        STANDBY (OFF)
                                    </x-filament::badge>
                                @endif
                            </div>
                        </div>

                        <div style="border: 1px solid rgba(156, 163, 175, 0.2); border-radius: 0.75rem; padding: 0.875rem;">
                            <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7;">
                                Debit Cabang 2
                            </div>
                            <div style="margin-top: 0.5rem; display: flex; align-items: baseline; gap: 0.375rem;">
                                <span style="font-size: 1.5rem; font-weight: 700; line-height: 1; color: #34d399;">
                                    {{ number_format($c2['debit'], 1) }}
                                </span>
                                <span style="font-size: 0.8rem; font-weight: 500; opacity: 0.75;">L/mnt</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
