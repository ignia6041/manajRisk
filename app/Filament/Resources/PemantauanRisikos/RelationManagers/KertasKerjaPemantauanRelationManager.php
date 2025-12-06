<?php

namespace App\Filament\Resources\PemantauanRisikos\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KertasKerjaPemantauanRelationManager extends RelationManager
{
    protected static string $relationship = 'KertasKerjaPemantauan';

    public function isReadOnly(): bool
    {
        return false;
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_kertas_kerjas_lanjutans')
                    ->numeric(),
                Textarea::make('realisasi_rtp')
                    ->columnSpanFull(),
                Textarea::make('realisasi_output_rtp')
                    ->columnSpanFull(),
                DatePicker::make('realisasi_waktu_rtp'),
                Textarea::make('bukti_dukung_rtp')
                    ->columnSpanFull(),
                TextInput::make('id_level_kemungkinan_residual_harapan')
                    ->numeric(),
                TextInput::make('id_level_dampak_residual_harapan')
                    ->numeric(),
                TextInput::make('id_level_risiko_residual_harapan')
                    ->numeric(),
                Textarea::make('keterangan_rtp')
                    ->columnSpanFull(),
                Textarea::make('daftar_rtp_lanjutan')
                    ->columnSpanFull(),
                Select::make('triwulan')
                    ->options(['I' => 'I', 'II' => 'I i', 'III' => 'I i i', 'IV' => 'I v']),
                TextInput::make('disetujui_oleh')
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Kertas Kerja Pemantauan')
            ->columns([
                TextColumn::make('realisasi_waktu_rtp')
                    ->date()
                    ->sortable(),
                TextColumn::make('levelKemungkinanResidualHarapan.nama_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('levelDampakResidualHarapan.nama_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('levelRisikoResidualHarapan.nama_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('triwulan')
                    ->badge(),
                TextColumn::make('created_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('disetujui_oleh')
                    ->label('Disetujui Oleh')
                    ->numeric()
                    ->sortable(),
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
}
