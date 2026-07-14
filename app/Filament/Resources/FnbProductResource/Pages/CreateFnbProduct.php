<?php

namespace App\Filament\Resources\FnbProductResource\Pages;

use App\Filament\Resources\FnbProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFnbProduct extends CreateRecord
{
    protected static string $resource = FnbProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
