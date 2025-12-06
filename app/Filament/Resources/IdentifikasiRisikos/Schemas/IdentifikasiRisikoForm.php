<?php

namespace App\Filament\Resources\IdentifikasiRisikos\Schemas;

use App\Models\AreaDampak;
use App\Models\KategoriRisiko;
use App\Models\Kegiatan;
use App\Models\KertasKerja;
use App\Models\LevelDampak;
use App\Models\User;
use App\Models\LevelKemungkinan;
use App\Models\LevelRisiko;
use App\Models\ProsesBisnis;
use App\Models\Risiko;
use App\Models\SasaranKegiatan;
use App\Models\SatuanKerja;
use App\Models\TimKerja;
use App\Enums\StatusEnum;
use App\Models\DataPegawai;
use App\Models\KertasKerjaLanjutan;
use App\Models\ResponRisiko;
use Closure;
use Dom\Text;
use Filament\Actions\Concerns\HasDropdown;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class IdentifikasiRisikoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Wizard::make([
                    Step::make('Identifikasi Risiko')
                        ->schema([
                            Select::make('tahun')
                                ->options([
                                    '2025' => '2025',
                                    '2026' => '2026',
                                    '2027' => '2027'
                                ])
                                ->searchable()
                                ->live()
                                ->required(),
                            Select::make('id_satker')
                                ->label('Satuan Kerja')
                                ->options(SatuanKerja::query()->pluck('nama_satker', 'id'))
                                ->default(
                                    function () {
                                        $user_role = Auth::user()->dataPegawai->role; // Ambil nilai default dari user login
                                        if ($user_role == "Superadmin") {
                                            return null;
                                        }

                                        $satker_id = Auth::user()->dataPegawai->id_satker;
                                        // $result = SatuanKerja::query()->where('id', $satker_id)->pluck('nama_satker', 'id');
                                        return $satker_id;
                                    }
                                )
                                ->disabled()
                                ->dehydrated()
                                ->live()
                                ->required(),
                            Select::make('id_tim_kerja')
                                ->live()
                                ->label('Tim Kerja')
                                ->options(
                                    TimKerja::query()->where('id_satker', Auth::user()->dataPegawai->id_satker)
                                        ->pluck('nama_tim', 'id')
                                        ->all()
                                )
                                ->preload()
                                ->searchable(),
                            Select::make('id_kegiatan')
                                ->label('Kegiatan')
                                ->options(Kegiatan::query()->pluck('nama_kegiatan', 'id'))
                                ->searchable()
                                ->live()
                                ->preload()   // Penting: muat opsi terlebih dahulu
                                ->required(),
                            Select::make('id_proses_bisnis')
                                ->label('Proses Bisnis')
                                ->options(ProsesBisnis::query()->pluck('nama_proses', 'id'))
                                ->searchable()
                                ->live()
                                ->preload()   // Penting: muat opsi terlebih dahulu
                                ->required(),
                            Select::make('id_sasaran_kegiatan')
                                ->label('Sasaran Kegiatan')
                                ->options(SasaranKegiatan::query()->pluck('deskripsi_sasaran', 'id'))
                                ->searchable()
                                ->live()
                                ->preload()   // Penting: muat opsi terlebih dahulu
                                ->required(),
                            TextInput::make('output')
                                ->live()
                                ->required(),
                            Select::make('id_risiko')
                                ->label('Risiko')
                                ->options(Risiko::query()->pluck('nama_risiko', 'id'))
                                ->live()
                                ->preload()   // Penting: muat opsi terlebih dahulu
                                ->searchable()
                                ->required(),
                            TextInput::make('penyebab')
                                ->live()
                                ->required(),
                            TextInput::make('dampak')
                                ->live()
                                ->required(),
                            Select::make('id_kategori')
                                ->label('Kategori Risiko')
                                ->options(KategoriRisiko::query()->pluck('nama_kategori', 'id'))
                                ->searchable()
                                ->preload()   // Penting: muat opsi terlebih dahulu
                                ->live()
                                ->required(),
                            Select::make('id_area_dampak')
                                ->label('Area Dampak')
                                ->options(AreaDampak::query()->pluck('nama_area', 'id'))
                                ->searchable()
                                ->preload()   // Penting: muat opsi terlebih dahulu
                                ->live()
                                ->required(),
                            Select::make('sumber')
                                ->options([
                                    'Internal' => 'Internal',
                                    'Eksternal' => 'Eksternal'
                                ])
                                ->live()
                                ->searchable()
                                ->preload()
                                ->required(),
                            DatePicker::make('created_at')
                                ->label('Tanggal Registrasi')
                                ->displayFormat('Y-m-d')  // Format yang ditampilkan di input
                                ->format('Y-m-d')         // Format saat disimpan di database
                                ->live()
                                ->default(now()),
                        ])->icon(Heroicon::CalendarDays),
                    Step::make('Analisis Risiko')
                        ->schema([
                            // ...
                            Select::make('id_tim_kerja')
                                ->label('Tim Kerja')
                                ->options(TimKerja::query()->pluck('nama_tim', 'id'))
                                ->formatStateUsing(fn($state, Get $get) => $get('id_tim_kerja'))
                                ->disabled(), // Tidak bisa diedit
                            Select::make('id_kegiatan')
                                ->label('Kegiatan')
                                ->options(Kegiatan::query()->pluck('nama_kegiatan', 'id'))
                                ->formatStateUsing(fn($state, Get $get) => $get('id_kegiatan'))
                                ->disabled(), // Tidak bisa diedit
                            Select::make('id_risiko')
                                ->label('Risiko')
                                ->options(Risiko::query()->pluck('nama_risiko', 'id'))
                                ->formatStateUsing(fn($state, Get $get) => $get('id_risiko'))
                                ->disabled(),
                            TextInput::make('penyebab')
                                ->formatStateUsing(fn($state, Get $get) => $get('penyebab'))
                                ->disabled(),
                            Select::make('id_level_kemungkinan_aktual')
                                ->label('Level Kemungkinan Aktual')
                                ->options(LevelKemungkinan::query()->pluck('nama_level', 'id'))
                                ->searchable()
                                ->required()
                                ->reactive()
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                    $fieldA = $get('id_level_dampak_aktual');
                                    if ($fieldA && $state) {
                                        $result = LevelRisiko::query()
                                            ->where('id_kemungkinan', $state)
                                            ->where('id_dampak', $fieldA)
                                            ->value('level_risiko');
                                        $set('id_level_risiko_aktual', $result);
                                    }
                                }),
                            TextInput::make('dampak')
                                ->formatStateUsing(fn($state, Get $get) => $get('dampak'))
                                ->disabled(),
                            Select::make('id_level_dampak_aktual')
                                ->label('Level Dampak Aktual')
                                ->options(LevelDampak::query()->pluck('nama_level', 'id'))
                                ->searchable()
                                ->required()
                                ->live()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                    $fieldA = $get('id_level_kemungkinan_aktual');
                                    if ($fieldA && $state) {
                                        $result = LevelRisiko::query()
                                            ->where('id_kemungkinan', $fieldA)
                                            ->where('id_dampak', $state)
                                            ->value('level_risiko');
                                        $set('id_level_risiko_aktual', $result);
                                    }
                                }),
                            TextInput::make('id_level_risiko_aktual')
                                ->label('Level Risiko Aktual')
                                ->required()
                                ->readOnly(),
                            TextInput::make('pengendalian_mitigasi')
                                ->label('Pengendalian/Mitigasi')
                                ->live()
                                ->required(),
                            Select::make('efektivitas')
                                ->options([
                                    'Efektif' => 'Efektif',
                                    'Tidak Efektif' => 'Tidak Efektif'
                                ])
                                ->searchable()
                                ->live()
                                ->required(),
                        ])->icon(Heroicon::MagnifyingGlass),
                    Step::make('Evaluasi Risiko')
                        ->schema([
                            // ...
                            TextInput::make('pengendalian_mitigasi')
                                ->formatStateUsing(fn($state, Get $get) => $get('pengendalian_mitigasi'))
                                ->disabled(), // Tidak bisa diedit
                            TextInput::make('efektivitas')
                                ->formatStateUsing(fn($state, Get $get) => $get('efektivitas'))
                                ->disabled(), // Tidak bisa diedit
                            Select::make('id_level_kemungkinan_residual')
                                ->label('Level Kemungkinan Residual')
                                ->options(LevelKemungkinan::query()->pluck('nama_level', 'id'))
                                ->searchable()
                                ->required()
                                ->reactive()
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                    $fieldA = $get('id_level_dampak_residual');
                                    if ($fieldA && $state) {
                                        $result = LevelRisiko::query()
                                            ->where('id_kemungkinan', $state)
                                            ->where('id_dampak', $fieldA)
                                            ->value('level_risiko');
                                        $set('id_level_risiko_residual', $result);
                                    }
                                }),
                            Select::make('id_level_dampak_residual')
                                ->label('Level Dampak Residual')
                                ->options(LevelDampak::query()->pluck('nama_level', 'id'))
                                ->searchable()
                                ->required()
                                ->reactive()
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                    $fieldA = $get('id_level_kemungkinan_residual');
                                    if ($fieldA && $state) {
                                        $result = LevelRisiko::query()
                                            ->where('id_kemungkinan', $fieldA)
                                            ->where('id_dampak', $state)
                                            ->value('level_risiko');
                                        $set('id_level_risiko_residual', $result);
                                    }
                                }),
                            TextInput::make('id_level_risiko_residual')
                                ->label('Level Risiko Residual')
                                ->required()
                                ->readOnly(),
                            TextInput::make('selera_risiko')
                                ->label('Selera Risiko')
                                ->default('11')
                                ->disabled(),
                            Select::make('id_respon_risiko')
                                ->label('Respons Risiko')
                                ->options(ResponRisiko::query()->pluck('nama_respons', 'id'))
                                ->searchable()
                                ->live()
                                ->required(),
                        ])->icon(Heroicon::Backward),
                    Step::make('RTP Risiko')
                        ->schema([
                            Select::make('id_tim_kerja')
                                ->label('Tim Kerja')
                                ->options(TimKerja::query()->pluck('nama_tim', 'id'))
                                ->disabled()
                                ->live(),
                            Select::make('id_kegiatan')
                                ->label('Kegiatan')
                                ->options(Kegiatan::query()->pluck('nama_kegiatan', 'id'))
                                ->formatStateUsing(fn($state, Get $get) => $get('id_kegiatan'))
                                ->disabled(), // Tidak bisa diedit
                            Select::make('id_risiko')
                                ->label('Risiko')
                                ->options(Risiko::query()->pluck('nama_risiko', 'id'))
                                ->formatStateUsing(fn($state, Get $get) => $get('id_risiko'))
                                ->disabled(),
                            TextInput::make('id_level_risiko_aktual')
                                ->label('Level Risiko Aktual')
                                ->formatStateUsing(fn($state, Get $get) => $get('id_level_risiko_aktual'))
                                ->disabled(), // Tidak bisa diedit
                            TextInput::make('pengendalian_mitigasi')
                                ->formatStateUsing(fn($state, Get $get) => $get('pengendalian_mitigasi'))
                                ->disabled(), // Tidak bisa diedit
                            TextInput::make('id_level_risiko_residual')
                                ->label('Level Risiko Residual')
                                ->formatStateUsing(fn($state, Get $get) => $get('id_level_risiko_residual'))
                                ->disabled(),



                            Section::make('Rencana Tindak Lanjut')
                                ->relationship('kertasKerjaLanjutan')
                                ->visible(fn(Get $get) => $get('id_respon_risiko') === 1)
                                ->mutateRelationshipDataBeforeSaveUsing(function (array $data, $record, Get $get) {
                                    $data['id_kertas_kerjas'] = $record->id;
                                    return $data;
                                })
                                ->schema([
                                    Hidden::make('id_kertas_kerjas'),
                                    TextInput::make('daftar_rtp')->label('Daftar RTP')->required()
                                        ->live(),
                                    TextInput::make('target_output_rtp')->label('Target Output RTP')->required()
                                        ->live(),
                                    Select::make('id_penanggungjawab')
                                        ->label('Penanggungjawab')
                                        ->options(
                                            DataPegawai::query()
                                                ->where('id_satker', Auth::user()->dataPegawai->id_satker)
                                                // ->whereHas(
                                                //     'timKerja',
                                                //     fn($query) =>
                                                //     $query->where('id', $globalTimKerjaId)
                                                // )
                                                ->pluck('nama_pegawai', 'id')
                                            // ->all()
                                        )
                                        ->preload()
                                        ->live()
                                        ->searchable()
                                        ->required(),
                                    DatePicker::make('target_waktu_rtp')
                                        ->label('Target Waktu RTP')
                                        ->displayFormat('Y-m-d')  // Format yang ditampilkan di input
                                        ->format('Y-m-d')         // Format saat disimpan di database
                                        ->live()
                                        ->required()
                                ])
                        ])
                        ->icon(Heroicon::RocketLaunch),
                ])->columnSpanFull()


            ]);
    }
}
