<?php

namespace App\Filament\Resources\PersetujuanRisikos\Tables;

use App\Filament\Exports\KertasKerjaExporter;
use App\Models\DataPegawai;
use App\Models\KertasKerja;
use App\Models\TimKerja;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Ramsey\Collection\Collection;

class PersetujuanRisikosTable
{

    public static function configure(Table $table): Table
    {

        return $table
            // ->query(function (Builder $query) {
            //     $satkerUser = Auth::user()->dataPegawai?->id_satker;
            //     if ($satkerUser === 1) {
            //         return KertasKerja::query();
            //     } else {

            //         return KertasKerja::where('id_satker', $satkerUser);
            //     }

            //     return $query->whereRaw('0 = 1'); // jaga agar query tetap valid jika null
            // })
            ->columns([
                //
                // TextColumn::make('timKerja.nama_tim')->hidden(),
                TextColumn::make('kegiatan.nama_kegiatan')->label('Kegiatan')->columnSpan(1)->wrap(),
                TextColumn::make('risiko.nama_risiko')->label('Risiko')->columnSpan(1)->wrap(),
                TextColumn::make('id_level_risiko_aktual')->label('Risiko Aktual'),
                TextColumn::make('pengendalian_mitigasi')->label('Pengendalian'),
                TextColumn::make('id_level_risiko_residual')->label('Risiko Residual'),
                TextColumn::make('kertasKerjaLanjutan.daftar_rtp')->label('Daftar RTP'),
                TextColumn::make('status_persetujuan')->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Belum ada' => 'gray',
                        'Disetujui' => 'success',
                        'Tidak Disetujui' => 'danger',
                    }),
            ])
            ->filters([
                //


                SelectFilter::make('id_tim_kerja')
                    ->label('Tim Kerja')
                    ->options(TimKerja::query()
                        ->where('id_satker', Auth::user()->dataPegawai->id_satker)
                        ->pluck('nama_tim', 'id'))
                    ->searchable()
                    ->preload()
            ])
            ->deferFilters(false)
            ->deselectAllRecordsWhenFiltered(false)
            ->recordActions([
                EditAction::make(),
            ])
            // ->headerActions([])
            ->toolbarActions([
                ExportAction::make()->exporter(KertasKerjaExporter::class)->label('Export Kertas Kerja'),
                DeleteBulkAction::make(),
                BulkActionGroup::make([
                    BulkAction::make('Disetujui')
                        ->action(function ($records) {
                            $id_satker = Auth::user()->dataPegawai->id_satker;
                            $kepalaSatker = DataPegawai::query()
                                ->where('id_satker', $id_satker)
                                ->where('role', 'Kepala Satker')
                                ->value('id');
                            foreach ($records as $record) {
                                $record->update(['status_persetujuan' => 'Disetujui']);
                                $record->update(['disetujui_oleh' => $kepalaSatker]);
                            }
                        })
                        ->requiresConfirmation(),
                    BulkAction::make('Tidak Disetujui')
                        ->action(function ($records) {
                            $id_satker = Auth::user()->dataPegawai->id_satker;
                            $kepalaSatker = DataPegawai::query()
                                ->where('id_satker', $id_satker)
                                ->where('role', 'Kepala Satker')
                                ->value('id');
                            foreach ($records as $record) {
                                $record->update(['disetujui_oleh' => $kepalaSatker]);
                                $record->update(['status_persetujuan' => 'Tidak Disetujui']);
                            }
                        }),
                ])->label('Persetujuan')
                    ->visible(fn() => Auth::user()->dataPegawai->role === 'Kepala Satker'),
            ]);
    }
}
