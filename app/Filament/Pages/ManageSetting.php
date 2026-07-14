<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use BackedEnum;

class ManageSetting extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan';

    protected static ?string $title = 'Pengaturan Toko';

    protected static ?string $slug = 'settings';

    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.manage-setting';

    public ?string $store_name = '';
    public ?string $hero_title = '';
    public ?string $hero_subtitle = '';

    public function mount(): void
    {
        $this->store_name = Setting::get('store_name', 'PromoTix');
        $this->hero_title = Setting::get('hero_title', 'Promo Terbaik, <span class="gradient-text">Satu Klik</span> Langsung Pesan');
        $this->hero_subtitle = Setting::get('hero_subtitle', 'Pesan tiket bioskop, makanan & minuman, aplikasi premium, dan karangan bunga tanpa perlu daftar akun. Langsung terhubung ke WhatsApp admin!');
    }

    public function settingsSchema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Toko')
                    ->description('Atur nama toko yang akan tampil di navbar, footer, dan judul halaman.')
                    ->icon(Heroicon::OutlinedBuildingStorefront)
                    ->schema([
                        TextInput::make('store_name')
                            ->label('Nama Toko')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: PromoTix')
                            ->helperText('Nama ini akan muncul di navbar, footer, dan title halaman.'),
                    ]),

                Section::make('Hero Section')
                    ->description('Atur teks utama yang tampil di halaman depan website.')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->schema([
                        Textarea::make('hero_title')
                            ->label('Judul Hero')
                            ->required()
                            ->rows(3)
                            ->placeholder('Promo Terbaik, Satu Klik Langsung Pesan')
                            ->helperText('Mendukung HTML. Gunakan <span class="gradient-text">teks</span> untuk teks berwarna gradient.'),

                        Textarea::make('hero_subtitle')
                            ->label('Subtitle Hero')
                            ->required()
                            ->rows(3)
                            ->placeholder('Pesan tiket bioskop, makanan & minuman...')
                            ->helperText('Deskripsi singkat di bawah judul hero.'),
                    ]),
            ]);
    }

    public function save(): void
    {
        Setting::set('store_name', $this->store_name);
        Setting::set('hero_title', $this->hero_title);
        Setting::set('hero_subtitle', $this->hero_subtitle);

        Notification::make()
            ->title('Pengaturan berhasil disimpan!')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->action('save')
                ->icon(Heroicon::OutlinedCheck),
        ];
    }
}
