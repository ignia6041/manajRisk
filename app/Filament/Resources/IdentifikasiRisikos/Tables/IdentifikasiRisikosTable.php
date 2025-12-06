<?php

namespace App\Filament\Resources\IdentifikasiRisikos\Tables;

use App\Models\KertasKerja;
use App\Models\TimKerja;
use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class IdentifikasiRisikosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // ->query(function (Builder $query) {
            // $satkerUser = Auth::user()->dataPegawai?->id_satker;
            // if ($satkerUser === 1) {
            //     // dd('kesini');
            //     // return KertasKerja::query()->all();
            // } else {

            //     return KertasKerja::where('id_satker', $satkerUser);
            // }

            // return $query->whereRaw('0 = 1'); // jaga agar query tetap valid jika null
            // })

            ->columns([
                TextColumn::make('timKerja.nama_tim')
                    ->label('Tim Kerja')
                    ->searchable(),
                TextColumn::make('kegiatan.nama_kegiatan')
                    ->label('Kegiatan')
                    ->searchable(),
                TextColumn::make('risiko.nama_risiko')
                    ->label('Risiko')
                    ->searchable(),
                TextColumn::make('penyebab')
                    ->searchable(),
                TextColumn::make('dampak')
                    ->searchable(),
                TextColumn::make('kategoriRisiko.nama_kategori')
                    ->label('Kategori')
                    ->searchable(),
                TextColumn::make('areaDampak.nama_area')
                    ->label('Area Dampak')
                    ->searchable(),
                TextColumn::make('sumber')
                    ->searchable(),
                TextColumn::make('id_level_risiko_aktual')
                    ->label('Risiko Aktual')
                    ->sortable()
            ])
            ->filters([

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
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
