<?php

namespace App\Filament\Resources\Risikos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RisikoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_risiko')
                    ->required(),
            ]);
    }
}
