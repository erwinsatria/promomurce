<?php

namespace App\Filament\Resources\FlowerProductResource\Pages;

use App\Filament\Resources\FlowerProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFlowerProduct extends EditRecord
{
    protected static string $resource = FlowerProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
