<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}

        <div style="margin-top: 1.5rem; display: flex; justify-content: flex-start;">
            <x-filament::button type="submit" size="lg">
                <strong style="font-weight: 700;">Simpan Pengaturan</strong>
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
