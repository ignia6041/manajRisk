<?php

namespace App\Filament\Resources\IdentifikasiRisikos\Pages;

use App\Filament\Resources\IdentifikasiRisikos\IdentifikasiRisikoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIdentifikasiRisiko extends EditRecord
{
    protected static string $resource = IdentifikasiRisikoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
