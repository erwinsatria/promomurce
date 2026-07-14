<x-filament-panels::page>
    {{ $this->settingsSchema }}

    <div class="flex justify-end mt-6">
        <x-filament::button wire:click="save" icon="heroicon-o-check">
            Simpan Pengaturan
        </x-filament::button>
    </div>
</x-filament-panels::page>
