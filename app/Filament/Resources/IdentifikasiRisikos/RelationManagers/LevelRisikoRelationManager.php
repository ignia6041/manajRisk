<?php

namespace App\Filament\Resources\IdentifikasiRisikos\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LevelRisikoRelationManager extends RelationManager
{
    protected static string $relationship = 'levelRisikoAktual';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_level')
                    ->required(),
                TextInput::make('id_kemungkinan')
                    ->required()
                    ->numeric(),
                TextInput::make('id_dampak')
                    ->required()
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama_level')
            ->columns([
                TextColumn::make('level_risiko')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nama_level')
                    ->searchable(),
                // TextColumn::make('id_kemungkinan')
                //     ->numeric()
                //     ->sortable(),
                // TextColumn::make('id_dampak')
                //     ->numeric()
                //     ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
    public function isReadOnly(): bool
    {
        return true;
    }
}
