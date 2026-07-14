<?php

namespace App\Filament\Resources\FlowerProductResource\Pages;

use App\Filament\Resources\FlowerProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFlowerProducts extends ListRecords
{
    protected static string $resource = FlowerProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
