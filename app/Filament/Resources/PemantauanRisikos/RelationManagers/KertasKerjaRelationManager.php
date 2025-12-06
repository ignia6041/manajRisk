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

class KertasKerjaRelationManager extends RelationManager
{
    protected static string $relationship = 'kertasKerja';
    public function isReadOnly(): bool
    {
        return true;
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_tim_kerja')
                    ->required()
                    ->numeric(),
                TextInput::make('id_kegiatan')
                    ->required()
                    ->numeric(),
                Textarea::make('output')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('id_risiko')
                    ->required()
                    ->numeric(),
                TextInput::make('id_proses_bisnis')
                    ->required()
                    ->numeric(),
                TextInput::make('tahun')
                    ->required(),
                TextInput::make('id_sasaran_kegiatan')
                    ->required()
                    ->numeric(),
                Select::make('jenis_risiko')
                    ->options(['Negatif' => 'Negatif', 'Positif' => 'Positif'])
                    ->required(),
                TextInput::make('id_satker')
                    ->required()
                    ->numeric(),
                Select::make('sumber')
                    ->options(['Internal' => 'Internal', 'Eksternal' => 'Eksternal'])
                    ->required(),
                TextInput::make('id_kategori')
                    ->required()
                    ->numeric(),
                Textarea::make('penyebab')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('dampak')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('id_area_dampak')
                    ->required()
                    ->numeric(),
                TextInput::make('id_level_kemungkinan_aktual')
                    ->required()
                    ->numeric(),
                TextInput::make('id_level_dampak_aktual')
                    ->required()
                    ->numeric(),
                TextInput::make('id_level_risiko_aktual')
                    ->required()
                    ->numeric(),
                Textarea::make('pengendalian_mitigasi')
                    ->required()
                    ->columnSpanFull(),
                Select::make('efektivitas')
                    ->options(['Efektif' => 'Efektif', 'Tidak Efektif' => 'Tidak efektif'])
                    ->required(),
                TextInput::make('id_level_kemungkinan_residual')
                    ->required()
                    ->numeric(),
                TextInput::make('id_level_dampak_residual')
                    ->required()
                    ->numeric(),
                TextInput::make('id_level_risiko_residual')
                    ->required()
                    ->numeric(),
                TextInput::make('selera_risiko')
                    ->required()
                    ->numeric()
                    ->default(11),
                TextInput::make('id_respon_risiko')
                    ->required()
                    ->numeric(),
                TextInput::make('id_kertas_kerjas_lanjutans')
                    ->numeric(),
                Select::make('status_persetujuan')
                    ->options(['Disetujui' => 'Disetujui', 'Tidak Disetujui' => 'Tidak disetujui']),
                TextInput::make('disetujui_oleh')
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Kertas Kerja')
            ->columns([
                TextColumn::make('timKerja.nama_tim')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kegiatan.nama_kegiatan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('risiko.nama_risiko')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('prosesBisnis.nama_proses')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tahun')
                    ->searchable(),
                TextColumn::make('kegiatan.nama_kegiatan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('jenis_risiko')
                    ->badge(),
                TextColumn::make('satuanKerja.nama_satker')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sumber')
                    ->badge(),
                TextColumn::make('id_kategori')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('areaDampak.nama_area')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('levelKemungkinanAktual.nama_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('levelDampakAktual.nama_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('levelRisikoAktual.level_risiko')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('efektivitas')
                    ->badge(),
                TextColumn::make('levelKemungkinanResidual.nama_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('levelDampakResidual.nama_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('levelRisikoResidual.level_risiko')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('selera_risiko')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('responRisiko.nama_respons')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status_persetujuan')
                    ->badge(),
                TextColumn::make('disetujui_oleh')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
