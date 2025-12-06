<?php

namespace App\Filament\Resources\PemantauanRisikos\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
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
                Textarea::make('nip_lama')
                    ->columnSpanFull(),
                Textarea::make('nip_baru')
                    ->columnSpanFull(),
                TextInput::make('nama_pegawai'),
                TextInput::make('username_pegawai'),
                // Select::make('role')
                //     ->options(['Ketua Tim' => 'Ketua tim', 'Kepala Satker' => 'Kepala satker']),
                // TextInput::make('id_satker')
                //     ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Data Pegawai')
            ->columns([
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
