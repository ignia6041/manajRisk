<?php

namespace App\Filament\Resources\IdentifikasiRisikos;

use App\Filament\Resources\IdentifikasiRisikos\Pages\CreateIdentifikasiRisiko;
use App\Filament\Resources\IdentifikasiRisikos\Pages\EditIdentifikasiRisiko;
use App\Filament\Resources\IdentifikasiRisikos\Pages\ListIdentifikasiRisikos;
use App\Filament\Resources\IdentifikasiRisikos\RelationManagers\RisikoRelationManager;
use App\Filament\Resources\IdentifikasiRisikos\Schemas\IdentifikasiRisikoForm;
use App\Filament\Resources\IdentifikasiRisikos\Tables\IdentifikasiRisikosTable;
use App\Models\KertasKerja;
use BackedEnum;
use UnitEnum;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class IdentifikasiRisikoResource extends Resource
{
    protected static ?string $model = KertasKerja::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::TableCells;

    protected static ?string $label = 'Registrasi Risiko';
    protected static string|null $navigationLabel = "Registrasi Risiko";
    protected static string | UnitEnum | null $navigationGroup = 'Kertas Kerja';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return IdentifikasiRisikoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IdentifikasiRisikosTable::configure($table);
    }


    public static function getRelations(): array
    {
        return [
            //
            RelationManagers\RisikoRelationManager::class,
            RelationManagers\TimKerjaRelationManager::class,
            RelationManagers\SasaranKegiatanRelationManager::class,
            RelationManagers\SatuanKerjaRelationManager::class,
            RelationManagers\KegiatanRelationManager::class,
            RelationManagers\ProsesBisnisRelationManager::class,
            RelationManagers\KategoriRisikoRelationManager::class,
            RelationManagers\ResponRisikoRelationManager::class,
            RelationManagers\LevelRisikoRelationManager::class,
            RelationManagers\AreaDampakRelationManager::class,
            RelationManagers\DataPegawaiRelationManager::class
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
            'index' => ListIdentifikasiRisikos::route('/'),
            'create' => CreateIdentifikasiRisiko::route('/create'),
            'edit' => EditIdentifikasiRisiko::route('/{record}/edit'),
        ];
    }
}
