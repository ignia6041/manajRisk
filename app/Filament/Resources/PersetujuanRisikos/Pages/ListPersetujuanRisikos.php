<?php

namespace App\Filament\Resources\PersetujuanRisikos\Pages;

use App\Filament\Resources\PersetujuanRisikos\PersetujuanRisikoResource;
use App\Models\DataPegawai;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListPersetujuanRisikos extends ListRecords
{
    protected static string $resource = PersetujuanRisikoResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
