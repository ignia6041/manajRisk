<?php

namespace App\Filament\Resources\Risikos\Pages;

use App\Filament\Resources\Risikos\RisikoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRisikos extends ListRecords
{
    protected static string $resource = RisikoResource::class;




    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
