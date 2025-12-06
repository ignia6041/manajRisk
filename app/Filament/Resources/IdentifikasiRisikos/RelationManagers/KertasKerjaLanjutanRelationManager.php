<?php

namespace App\Filament\Resources\IdentifikasiRisikos\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KertasKerjaLanjutanRelationManager extends RelationManager
{
    protected static string $relationship = 'kertasKerjaLanjutan';
    public function isReadOnly(): bool
    {
        return true;
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_kertas_kerjas')
                    ->required()
                    ->numeric(),
                Textarea::make('daftar_rtp')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('target_output_rtp')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('id_penanggungjawab')
                    ->required()
                    ->numeric(),
                DatePicker::make('target_waktu_rtp')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Kertas Kerja Lanjutan')
            ->columns([
                // TextColumn::make('id_kertas_kerjas')
                //     ->numeric()
                //     ->sortable(),
                // TextColumn::make('id_penanggungjawab')
                //     ->numeric()
                //     ->sortable(),
                TextColumn::make('daftar_rtp')
                    ->sortable(),
                TextColumn::make('target_waktu_rtp')
                    ->date()
                    ->sortable(),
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
