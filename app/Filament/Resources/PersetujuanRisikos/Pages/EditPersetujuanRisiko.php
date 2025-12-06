<?php

namespace App\Filament\Resources\PersetujuanRisikos\Pages;

use App\Filament\Resources\PersetujuanRisikos\PersetujuanRisikoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPersetujuanRisiko extends EditRecord
{
    protected static string $resource = PersetujuanRisikoResource::class;
    public function isReadOnly(): bool
    {
        return true;
    }
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
