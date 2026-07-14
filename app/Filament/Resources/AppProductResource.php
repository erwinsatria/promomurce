<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class AppProductResource extends Resource
{
    protected static ?string $model = Product::class;
    
    protected static ?string $slug = 'app-products';
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-device-phone-mobile';
    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Produk';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Aplikasi Premium';
    protected static ?string $modelLabel = 'Aplikasi Premium';
    protected static ?string $pluralModelLabel = 'Aplikasi Premium';

    public static function getNavigationItems(): array
    {
        $items = [];
        
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('categories')) {
                return parent::getNavigationItems();
            }

            $parent = Category::where('slug', 'aplikasi-premium')->first();
            if ($parent && $parent->children->count() > 0) {
                foreach ($parent->children as $child) {
                    $items[] = \Filament\Navigation\NavigationItem::make($child->name)
                        ->group('Aplikasi Premium')
                        ->icon('heroicon-o-device-phone-mobile')
                        ->url(static::getUrl('index', ['sub_category' => $child->id]))
                        ->isActiveWhen(fn () => request()->routeIs(static::getRouteBaseName() . '.*') && request('sub_category') == $child->id);
                }
            } else {
                $items = parent::getNavigationItems();
            }
        } catch (\Exception $e) {
            $items = parent::getNavigationItems();
        }
        
        return $items;
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery()->where('item_type', 'app_premium');
        
        if (request()->has('sub_category')) {
            $query->where('category_id', request('sub_category'));
        }
        
        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->schema([
                        \Filament\Forms\Components\Hidden::make('item_type')->default('app_premium'),
                        TextInput::make('name')
                            ->label('Nama Produk')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (\Filament\Schemas\Components\Utilities\Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        \Filament\Forms\Components\Hidden::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Select::make('category_id')
                            ->label('Kategori')
                            ->options(function () {
                                return Category::active()->get()->mapWithKeys(function ($category) {
                                    return [$category->id => $category->getBreadcrumb()];
                                });
                            })
                            ->searchable()
                            ->required(),

                        TextInput::make('price')
                            ->label('Harga (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->default(0),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->columnSpanFull(),

                        FileUpload::make('image')
                            ->label('Gambar')
                            ->image()
                            ->directory('products')
                            ->maxSize(2048),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->circular()
                    ->defaultImageUrl(fn () => 'https://ui-avatars.com/api/?name=P&background=random'),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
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
            'index' => Pages\ListAppProducts::route('/'),
            ];
    }
}
