<?php

namespace App\Filament\Resources\SasaranKegiatans\Tables;

use App\Models\SasaranStrategis;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SasaranKegiatansTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('deskripsi_sasaran')
                    ->label('Sasaran Kegiatan')
                    ->searchable()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
