<?php

namespace App\Filament\Resources\SasaranKegiatans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SasaranKegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('deskripsi_sasaran')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('id_sasaran_strategis')
                    ->required()
                    ->numeric(),
            ]);
    }
}
