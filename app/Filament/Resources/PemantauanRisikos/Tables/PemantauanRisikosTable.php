<?php

namespace App\Filament\Resources\PemantauanRisikos\Tables;

use App\Models\KertasKerja;
use App\Models\KertasKerjaLanjutan;
use App\Models\TimKerja;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PemantauanRisikosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // ->query(function (Builder $query) {
            //     $satkerUser = Auth::user()->dataPegawai?->id_satker;
            //     if ($satkerUser === 1) {
            //         return KertasKerjaLanjutan::query();
            //     } else {

            //         return KertasKerjaLanjutan::query()->whereHas('kertasKerja', function ($query) {
            //             $query->where('kertas_kerjas.id_satker', Auth::user()->dataPegawai?->id_satker);
            //         });
            //     }

            //     return $query->whereRaw('0 = 1'); // jaga agar query tetap valid jika null
            // })
            ->columns([
                //
                TextColumn::make('kertasKerja.kegiatan.nama_kegiatan')->label('Kegiatan')->columnSpan(1)->wrap(),
                TextColumn::make('kertasKerja.id_tim_kerja')->hidden(),
                TextColumn::make('kertasKerja.risiko.nama_risiko')->label('Risiko')->columnSpan(1)->wrap(),
                TextColumn::make('daftar_rtp')->label('Daftar RTP'),
                TextColumn::make('target_output_rtp')->label('Target Output RTP'),
                TextColumn::make('dataPegawai.nama_pegawai')
                    ->label('Penanggungjawab'),
                TextColumn::make('target_waktu_rtp')
                    ->label('Target Waktu RTP')
            ])
            ->filters([
                SelectFilter::make('kertasKerja.id_tim_kerja')
                    ->label('Tim Kerja')
                    ->relationship('kertasKerja.timKerja', 'nama_tim', fn($query) => $query->where('id_satker', Auth::user()->dataPegawai->id_satker))
                    ->options(fn() => TimKerja::where('id_satker', Auth::user()->dataPegawai->id_satker)->pluck('nama_tim', 'id'))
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
