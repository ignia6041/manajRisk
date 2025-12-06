<?php

namespace App\Filament\Resources\PemantauanRisikos\Pages;

use App\Filament\Resources\PemantauanRisikos\PemantauanRisikoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPemantauanRisikos extends ListRecords
{
    protected static string $resource = PemantauanRisikoResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
