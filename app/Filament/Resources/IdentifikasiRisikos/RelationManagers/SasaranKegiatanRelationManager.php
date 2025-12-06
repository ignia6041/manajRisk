<?php

namespace App\Filament\Resources\IdentifikasiRisikos\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SasaranKegiatanRelationManager extends RelationManager
{
    protected static string $relationship = 'sasaranKegiatan';
    public function isReadOnly(): bool
    {
        return true;
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('deskripsi_sasaran')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('id_sasaran_strategis')
                    ->required()
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('deskripsi_sasaran')
            ->columns([
                // TextColumn::make('id_sasaran_strategis')
                //     ->numeric()
                //     ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
