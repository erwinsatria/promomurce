<?php

namespace App\Filament\Resources\FnbProductResource\Pages;

use App\Filament\Resources\FnbProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFnbProducts extends ListRecords
{
    protected static string $resource = FnbProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
