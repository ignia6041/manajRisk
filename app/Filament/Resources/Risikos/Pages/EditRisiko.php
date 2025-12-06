<?php

namespace App\Filament\Resources\Risikos\Pages;

use App\Filament\Resources\Risikos\RisikoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRisiko extends EditRecord
{
    protected static string $resource = RisikoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
