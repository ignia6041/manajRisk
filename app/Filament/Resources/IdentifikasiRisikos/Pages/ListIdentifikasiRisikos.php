<?php

namespace App\Filament\Resources\IdentifikasiRisikos\Pages;

use App\Filament\Resources\IdentifikasiRisikos\IdentifikasiRisikoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIdentifikasiRisikos extends ListRecords
{
    protected static string $resource = IdentifikasiRisikoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
