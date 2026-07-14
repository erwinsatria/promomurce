<?php

namespace App\Filament\Resources\AppProductResource\Pages;

use App\Filament\Resources\AppProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAppProduct extends CreateRecord
{
    protected static string $resource = AppProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
