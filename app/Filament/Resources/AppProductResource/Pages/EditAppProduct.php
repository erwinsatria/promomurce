<?php

namespace App\Filament\Resources\AppProductResource\Pages;

use App\Filament\Resources\AppProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAppProduct extends EditRecord
{
    protected static string $resource = AppProductResource::class;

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
