<?php

namespace App\Filament\Resources\BioskopProductResource\Pages;

use App\Filament\Resources\BioskopProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBioskopProducts extends ListRecords
{
    protected static string $resource = BioskopProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
