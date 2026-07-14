<?php

namespace App\Filament\Resources\AppProductResource\Pages;

use App\Filament\Resources\AppProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAppProducts extends ListRecords
{
    protected static string $resource = AppProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
