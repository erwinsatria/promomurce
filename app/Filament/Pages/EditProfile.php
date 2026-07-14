<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
                TextInput::make('admin_whatsapp')
                    ->label('Nomor WhatsApp Admin')
                    ->placeholder('Contoh: 6281234567890')
                    ->required()
                    ->maxLength(20)
                    ->helperText('Nomor WhatsApp untuk menerima pesanan (gunakan format 62...)'),
            ]);
    }
}
