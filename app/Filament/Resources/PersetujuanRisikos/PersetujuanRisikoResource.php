<?php

namespace App\Filament\Resources\PersetujuanRisikos;

use App\Filament\Resources\PersetujuanRisikos\Pages\CreatePersetujuanRisiko;
use App\Filament\Resources\PersetujuanRisikos\Pages\EditPersetujuanRisiko;
use App\Filament\Resources\PersetujuanRisikos\Pages\ListPersetujuanRisikos;
use App\Filament\Resources\PersetujuanRisikos\RelationManagers\KertasKerjaPemantauanRelationManager;
use App\Filament\Resources\PersetujuanRisikos\RelationManagers\KertasKerjaRelationManager;
use App\Filament\Resources\PersetujuanRisikos\Schemas\PersetujuanRisikoForm;
use App\Filament\Resources\PersetujuanRisikos\Tables\PersetujuanRisikosTable;
use App\Models\KertasKerja;
use App\Models\KertasKerjaLanjutan;
use BackedEnum;
use Filament\Resources\RelationManagers\RelationManager;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PersetujuanRisikoResource extends Resource
{
    // protected static ?string $model = KertasKerjaLanjutan::class;
    protected static ?string $model = KertasKerja::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShieldCheck;

    protected static ?string $recordTitleAttribute = 'Persetujuan Risiko';

    protected static ?string $label = 'Persetujuan Risiko';
    protected static string|null $navigationLabel = "Persetujuan Risiko";
    protected static string | UnitEnum | null $navigationGroup = 'Kertas Kerja';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return PersetujuanRisikoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PersetujuanRisikosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
            // KertasKerjaRelationManager::class,
            // KertasKerjaPemantauanRelationManager::class
        ];
    }

    // Di Resource class (misal KertasKerjaLanjutanResource.php)
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $userRole = Auth::user()->dataPegawai->role;
        $userSatkerId = Auth::user()->dataPegawai->id_satker;

        if ($userRole === 'Superadmin') {
            return $query;
        }
        // Role lain (hanya data milik satker user)
        return $query->where('id_satker', $userSatkerId);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPersetujuanRisikos::route('/'),
            // 'edit' => EditPersetujuanRisiko::route('/{record}/edit'),
        ];
    }
    // public static function canCreate(): bool
    // {
    //     return false;
    // }
}
