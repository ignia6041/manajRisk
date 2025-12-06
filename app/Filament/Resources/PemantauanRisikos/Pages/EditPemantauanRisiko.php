<?php

namespace App\Filament\Resources\PemantauanRisikos\Pages;

use App\Filament\Resources\PemantauanRisikos\PemantauanRisikoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPemantauanRisiko extends EditRecord
{
    protected static string $resource = PemantauanRisikoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
