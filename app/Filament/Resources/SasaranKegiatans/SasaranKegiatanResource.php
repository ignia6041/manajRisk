<?php

namespace App\Filament\Resources\SasaranKegiatans;


use App\Filament\Resources\SasaranKegiatans\Pages\CreateSasaranKegiatan;
use App\Filament\Resources\SasaranKegiatans\Pages\EditSasaranKegiatan;
use App\Filament\Resources\SasaranKegiatans\Pages\ListSasaranKegiatans;
use App\Filament\Resources\SasaranKegiatans\RelationManagers\SasaranStrategisRelationManager;
use App\Filament\Resources\SasaranKegiatans\Schemas\SasaranKegiatanForm;
use App\Filament\Resources\SasaranKegiatans\Tables\SasaranKegiatansTable;
use App\Models\SasaranKegiatan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SasaranKegiatanResource extends Resource
{
    protected static ?string $model = SasaranKegiatan::class;
    protected static string | UnitEnum | null $navigationGroup = 'Bank';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cube;

    public static function form(Schema $schema): Schema
    {
        return SasaranKegiatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SasaranKegiatansTable::configure($table);
        // return $table
        //     ->columns([
        //         TextColumn::make('deskripsi_sasaran')
        //             ->label('Sasaran Kegiatan')
        //             ->searchable(),
        // TextColumn::make('sasaranStrategis.deskripsi_sasaran')
        //     ->label('Sasaran Strategis')
        //     ->searchable(),
        // TextColumn::make('id_sasaran_strategis')
        //     ->searchable(),
        // ]);
    }

    public static function getRelations(): array
    {
        return [
            //
            RelationManagers\SasaranStrategisRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSasaranKegiatans::route('/'),
            'create' => CreateSasaranKegiatan::route('/create'),
            'edit' => EditSasaranKegiatan::route('/{record}/edit'),
        ];
    }
}
