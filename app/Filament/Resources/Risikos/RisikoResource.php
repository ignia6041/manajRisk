<?php

namespace App\Filament\Resources\Risikos;

use App\Filament\Resources\Risikos\Pages\CreateRisiko;
use App\Filament\Resources\Risikos\Pages\EditRisiko;
use App\Filament\Resources\Risikos\Pages\ListRisikos;
use App\Filament\Resources\Risikos\Schemas\RisikoForm;
use App\Filament\Resources\Risikos\Tables\RisikosTable;
use App\Models\Risiko;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RisikoResource extends Resource
{
    protected static ?string $model = Risiko::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BookOpen;
    protected static string|null $navigationLabel = "Bank Risiko";
    protected static string|null $label = "Bank Risiko";
    protected static string | UnitEnum | null $navigationGroup = 'Bank';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return RisikoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RisikosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRisikos::route('/'),
            'create' => CreateRisiko::route('/create'),
            'edit' => EditRisiko::route('/{record}/edit'),
        ];
    }
}
