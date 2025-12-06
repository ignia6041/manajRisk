<?php

namespace App\Filament\Resources\PersetujuanRisikos\Schemas;

use App\Models\AreaDampak;
use App\Models\DataPegawai;
use App\Models\KategoriRisiko;
use App\Models\Kegiatan;
use App\Models\LevelDampak;
use App\Models\LevelKemungkinan;
use App\Models\LevelRisiko;
use App\Models\ProsesBisnis;
use App\Models\ResponRisiko;
use App\Models\Risiko;
use App\Models\SasaranKegiatan;
use App\Models\SatuanKerja;
use App\Models\TimKerja;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Grouping\Group as GroupingGroup;

class PersetujuanRisikoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Wizard::make([
                    Step::make('Identifikasi Risiko')
                        ->schema([
                            //
                            TextInput::make('tahun')
                                ->required(),
                            Select::make('id_satker')
                                ->label('Satuan Kerja')
                                ->options(SatuanKerja::query()->pluck('nama_satker', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('id_tim_kerja')
                                ->label('Tim Kerja')
                                ->options(TimKerja::query()->pluck('nama_tim', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('id_kegiatan')
                                ->label('Kegiatan')
                                ->options(Kegiatan::query()->pluck('nama_kegiatan', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('id_proses_bisnis')
                                ->label('Proses Bisnis')
                                ->options(ProsesBisnis::query()->pluck('nama_proses', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('id_sasaran_kegiatan')
                                ->label('Sasaran Kegiatan')
                                ->options(SasaranKegiatan::query()->pluck('deskripsi_sasaran', 'id'))
                                ->searchable()
                                ->required(),
                            TextInput::make('output')
                                ->required(),
                            Select::make('id_risiko')
                                ->label('Risiko')
                                ->options(Risiko::query()->pluck('nama_risiko', 'id'))
                                ->searchable()
                                ->required(),
                            TextInput::make('penyebab')
                                ->required(),
                            TextInput::make('dampak')
                                ->required(),
                            Select::make('id_kategori')
                                ->label('Kategori Risiko')
                                ->options(KategoriRisiko::query()->pluck('nama_kategori', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('id_area_dampak')
                                ->label('Area Dampak')
                                ->options(AreaDampak::query()->pluck('nama_area', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('sumber')
                                ->options([
                                    'Internal' => 'Internal',
                                    'Eksternal' => 'Eksternal'
                                ])
                                ->required(),
                            DatePicker::make('created_at')
                                ->label('Tanggal Registrasi')
                                ->displayFormat('Y-m-d')  // Format yang ditampilkan di input
                                ->format('Y-m-d')         // Format saat disimpan di database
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
                                ->required(),
                            Select::make('efektivitas')
                                ->options([
                                    'Efektif' => 'Efektif',
                                    'Tidak Efektif' => 'Tidak Efektif'
                                ])
                                ->searchable()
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

                        ])
                        ->icon(Heroicon::Backward)
                        ->afterValidation(function (Get $get) {
                            // $field = $get('id_respon_risiko');
                            // if ($field != 1) {
                            //     throw new Halt();
                            // }
                        }),
                    Step::make('RTP Risiko')
                        ->schema([
                            // ...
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

                            Group::make()
                                ->relationship('kertasKerjaLanjutan')
                                ->visible(fn(Get $get) => $get('id_respon_risiko') === 1)
                                ->schema([
                                    TextInput::make('daftar_rtp')->label('Daftar RTP')->required(),
                                    TextInput::make('target_output_rtp')->label('Target Output RTP')->required(),
                                    Select::make('id_penanggungjawab')
                                        ->label('Penanggungjawab')
                                        ->options(DataPegawai::query()->pluck('nama_pegawai', 'id'))
                                        ->searchable()
                                        ->required(),
                                    DatePicker::make('target_waktu_rtp')
                                        ->label('Target Waktu RTP')
                                        ->displayFormat('Y-m-d')  // Format yang ditampilkan di input
                                        ->format('Y-m-d')         // Format saat disimpan di database
                                        ->required()
                                ])
                        ])
                        ->icon(Heroicon::RocketLaunch),
                    Step::make('Pemantauan RTP')
                        ->schema([
                            Group::make()
                                ->relationship('kertasKerjaLanjutan')
                                ->visible(fn(Get $get) => $get('id_respon_risiko') === 1)
                                ->schema([
                                    Repeater::make('Pemantauan RTP')
                                        ->maxItems(4) // batasi maksimal 4 item
                                        ->Label('Pemantauan RTP')
                                        ->relationship('KertasKerjaPemantauan')
                                        ->schema([
                                            Group::make()
                                                ->columnSpan(1)
                                                ->schema([
                                                    TextInput::make('realisasi_rtp')
                                                        ->label('Realisasi RTP')
                                                        ->required(),
                                                    TextInput::make('realisasi_output_rtp')
                                                        ->label('Realisasi Output RTP')
                                                        ->required(),
                                                    Select::make('id_level_kemungkinan_residual_harapan')
                                                        ->label('Level Kemungkinan Residual Harapan')
                                                        ->options(LevelKemungkinan::query()->pluck('nama_level', 'id'))
                                                        ->searchable()
                                                        ->required()
                                                        ->reactive()
                                                        ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                                            $fieldA = $get('id_level_dampak_residual_harapan');
                                                            if ($fieldA && $state) {
                                                                $result = LevelRisiko::query()
                                                                    ->where('id_kemungkinan', $state)
                                                                    ->where('id_dampak', $fieldA)
                                                                    ->value('level_risiko');
                                                                $set('id_level_risiko_residual_harapan', $result);
                                                            }
                                                        }),
                                                    Select::make('id_level_dampak_residual_harapan')
                                                        ->label('Level Dampak Residual Harapan')
                                                        ->options(LevelDampak::query()->pluck('nama_level', 'id'))
                                                        ->searchable()
                                                        ->required()
                                                        ->reactive()
                                                        ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                                            $fieldA = $get('id_level_kemungkinan_residual_harapan');
                                                            if ($fieldA && $state) {
                                                                $result = LevelRisiko::query()
                                                                    ->where('id_kemungkinan', $fieldA)
                                                                    ->where('id_dampak', $state)
                                                                    ->value('level_risiko');
                                                                $set('id_level_risiko_residual_harapan', $result);
                                                            }
                                                        }),

                                                    TextInput::make('id_level_risiko_residual_harapan')
                                                        ->label('Level Risiko Residual Harapan')
                                                        ->required()
                                                        ->readOnly(),
                                                ]),
                                            Group::make()
                                                ->columnSpan(1)
                                                ->schema([
                                                    TextInput::make('bukti_dukung_rtp')
                                                        ->label('Bukti Dukung RTP')
                                                        ->url()
                                                        ->live()
                                                        ->required(),
                                                    DatePicker::make('realisasi_waktu_rtp')
                                                        ->label('Realisasi Waktu RTP')
                                                        ->displayFormat('Y-m-d')  // Format yang ditampilkan di input
                                                        ->live()
                                                        ->format('Y-m-d')         // Format saat disimpan di database
                                                        ->required(),
                                                    TextInput::make('keterangan_rtp')
                                                        ->label('Keterangan RTP')
                                                        ->live()
                                                        ->required(),
                                                    TextInput::make('daftar_rtp_lanjutan')
                                                        ->live()
                                                        ->label('Daftar RTP Lanjutan')
                                                        ->required(),
                                                    Select::make('triwulan')
                                                        ->live()
                                                        ->required()
                                                        ->searchable()
                                                        ->options(['I' => 'I', 'II' => 'II', 'III' => 'III', 'IV' => 'IV']),
                                                ])
                                        ])->columns(2)
                                ])
                        ])
                        ->icon(Heroicon::Swatch),
                ])->columnSpanFull(),
            ]);
    }
}
