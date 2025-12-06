<?php

namespace App\Filament\Resources\PemantauanRisikos;

use App\Filament\Resources\PemantauanRisikos\Pages\CreatePemantauanRisiko;
use App\Filament\Resources\PemantauanRisikos\Pages\EditPemantauanRisiko;
use App\Filament\Resources\PemantauanRisikos\Pages\ListPemantauanRisikos;
use App\Filament\Resources\PemantauanRisikos\Schemas\PemantauanRisikoForm;
use App\Filament\Resources\PemantauanRisikos\Tables\PemantauanRisikosTable;
use App\Models\KertasKerjaLanjutan;
use App\Models\KertasKerjaPemantauan;
use App\Models\PemantauanRisiko;
use BackedEnum;
use Filament\Resources\RelationManagers\RelationGroup;
use Filament\Resources\RelationManagers\RelationManager;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PemantauanRisikoResource extends Resource
{
    protected static ?string $model = KertasKerjaLanjutan::class;
    protected static ?string $label = 'Pemantauan Risiko';
    protected static string|null $navigationLabel = "Pemantauan Risiko";
    protected static string | UnitEnum | null $navigationGroup = 'Kertas Kerja';
    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Swatch;

    public static function form(Schema $schema): Schema
    {
        return PemantauanRisikoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PemantauanRisikosTable::configure($table);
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
        return $query->whereHas('kertasKerja', function ($q) use ($userSatkerId) {
            $q->where('id_satker', $userSatkerId);
        });
    }

    public static function getRelations(): array
    {
        return [
            // //
            RelationGroup::make('Group Relationship', [
                RelationManagers\DataPegawaiRelationManager::class,
                RelationManagers\KertasKerjaRelationManager::class,
                RelationManagers\KertasKerjaPemantauanRelationManager::class

            ])
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
    public static function getPages(): array
    {
        return [
            'index' => ListPemantauanRisikos::route('/'),
            'edit' => EditPemantauanRisiko::route('/{record}/edit'),
        ];
    }
}
