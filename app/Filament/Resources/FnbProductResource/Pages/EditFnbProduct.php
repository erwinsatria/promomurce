<?php

namespace App\Filament\Resources\FnbProductResource\Pages;

use App\Filament\Resources\FnbProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFnbProduct extends EditRecord
{
    protected static string $resource = FnbProductResource::class;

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
