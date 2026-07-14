<?php

namespace App\Filament\Resources\FlowerProductResource\Pages;

use App\Filament\Resources\FlowerProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFlowerProduct extends CreateRecord
{
    protected static string $resource = FlowerProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
