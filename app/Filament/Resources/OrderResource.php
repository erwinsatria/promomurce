<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\RatingToken;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Forms\Components\KeyValue;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-shopping-cart';

    protected static string | UnitEnum | null $navigationGroup = 'Pesanan';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Pesanan';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->with(['product:id,name', 'ratingToken:id,order_id,is_used', 'rating:id,order_id']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pelanggan')
                    ->schema([
                        TextInput::make('order_number')
                            ->label('No. Pesanan')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('customer_name')
                            ->label('Nama Pelanggan')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('customer_phone')
                            ->label('No. WhatsApp')
                            ->required()
                            ->tel()
                            ->maxLength(20),

                        Select::make('item_type')
                            ->label('Jenis Pesanan')
                            ->options([
                                'bioskop' => '🎬 Tiket Bioskop',
                                'fnb' => '🍔 Food & Beverage',
                                'app_premium' => '📱 Aplikasi Premium',
                                'karangan_bunga' => '💐 Karangan Bunga',
                            ])
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => '⏳ Menunggu',
                                'processing' => '🔄 Diproses',
                                'completed' => '✅ Selesai',
                                'cancelled' => '❌ Dibatalkan',
                            ])
                            ->default('pending')
                            ->required(),

                        Select::make('product_id')
                            ->label('Produk')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ])->columns(2),

                Section::make('Detail Formulir')
                    ->schema([
                        KeyValue::make('form_data')
                            ->label('Data Formulir')
                            ->keyLabel('Field')
                            ->valueLabel('Nilai')
                            ->addActionLabel('Tambah Field')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer_phone')
                    ->label('WhatsApp')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('item_type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'bioskop' => '🎬 Bioskop',
                        'fnb' => '🍔 F&B',
                        'app_premium' => '📱 App',
                        'karangan_bunga' => '💐 Bunga',
                        default => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'bioskop' => 'info',
                        'fnb' => 'warning',
                        'app_premium' => 'success',
                        'karangan_bunga' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'pending' => 'Menunggu',
                        'processing' => 'Diproses',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('has_rating')
                    ->label('Rating')
                    ->boolean()
                    ->getStateUsing(fn (Order $record) => $record->rating !== null)
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('warning')
                    ->falseColor('gray'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu',
                        'processing' => 'Diproses',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),

                Tables\Filters\SelectFilter::make('item_type')
                    ->label('Jenis')
                    ->options([
                        'bioskop' => 'Tiket Bioskop',
                        'fnb' => 'Food & Beverage',
                        'app_premium' => 'Aplikasi Premium',
                        'karangan_bunga' => 'Karangan Bunga',
                    ]),
            ])
            ->actions([
                \Filament\Actions\Action::make('generate_rating_token')
                    ->label('Buat Link Rating')
                    ->icon('heroicon-o-link')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Buat Link Rating')
                    ->modalDescription('Link rating sekali pakai akan dibuat untuk pesanan ini.')
                    ->visible(fn (Order $record) => $record->status === 'completed' && !$record->ratingToken)
                    ->action(function (Order $record) {
                        $token = RatingToken::create([
                            'order_id' => $record->id,
                            'expires_at' => now()->addDays(7),
                        ]);

                        Notification::make()
                            ->title('Link Rating Dibuat!')
                            ->body("URL: {$token->getUrl()}")
                            ->success()
                            ->persistent()
                            ->actions([
                                \Filament\Actions\Action::make('copy')
                                    ->label('Buka Link')
                                    ->url($token->getUrl(), shouldOpenInNewTab: true),
                            ])
                            ->send();
                    }),

                \Filament\Actions\Action::make('view_rating_link')
                    ->label('Lihat Link')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->visible(fn (Order $record) => $record->ratingToken !== null && !$record->ratingToken->is_used)
                    ->action(function (Order $record) {
                        Notification::make()
                            ->title('Link Rating')
                            ->body($record->ratingToken->getUrl())
                            ->info()
                            ->persistent()
                            ->actions([
                                \Filament\Actions\Action::make('copy')
                                    ->label('Buka Link')
                                    ->url($record->ratingToken->getUrl(), shouldOpenInNewTab: true),
                            ])
                            ->send();
                    }),

                \Filament\Actions\Action::make('mark_completed')
                    ->label('Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record) => $record->status !== 'completed' && $record->status !== 'cancelled')
                    ->action(fn (Order $record) => $record->update(['status' => 'completed'])),

                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            ];
    }
}
