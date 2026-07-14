<?php

namespace App\Filament\Resources\BioskopProductResource\Pages;

use App\Filament\Resources\BioskopProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBioskopProduct extends CreateRecord
{
    protected static string $resource = BioskopProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
