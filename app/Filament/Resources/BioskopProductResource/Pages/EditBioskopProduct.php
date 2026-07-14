<?php

namespace App\Filament\Resources\BioskopProductResource\Pages;

use App\Filament\Resources\BioskopProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBioskopProduct extends EditRecord
{
    protected static string $resource = BioskopProductResource::class;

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
