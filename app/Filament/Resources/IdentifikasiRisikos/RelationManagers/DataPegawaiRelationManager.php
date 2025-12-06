<?php

namespace App\Filament\Resources\IdentifikasiRisikos\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DataPegawaiRelationManager extends RelationManager
{
    protected static string $relationship = 'dataPegawai';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nip_lama')
                    ->required(),
                TextInput::make('nip_baru')
                    ->required(),
                TextInput::make('nama_pegawai')
                    ->required(),
                TextInput::make('username_pegawai')
                    ->required(),
                Select::make('role')
                    ->options(['Ketua tim' => 'Ketua tim', 'Kepala Satker' => 'Kepala satker'])
                    ->required(),
                TextInput::make('id_satker')
                    ->required()
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama_pegawai')
            ->columns([
                TextColumn::make('nip_lama')
                    ->searchable(),
                TextColumn::make('nip_baru')
                    ->searchable(),
                TextColumn::make('nama_pegawai')
                    ->searchable(),
                TextColumn::make('username_pegawai')
                    ->searchable(),
                // TextColumn::make('role')
                //     ->badge(),
                // TextColumn::make('id_satker')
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
    public function isReadOnly(): bool
    {
        return true;
    }
}
