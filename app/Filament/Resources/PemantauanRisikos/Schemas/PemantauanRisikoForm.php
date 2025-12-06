<?php

namespace App\Filament\Resources\PemantauanRisikos\Schemas;

use App\Models\Kegiatan;
use App\Models\KertasKerja;
use App\Models\KertasKerjaPemantauan;
use App\Models\LevelDampak;
use App\Models\LevelKemungkinan;
use App\Models\LevelRisiko;
use App\Models\Risiko;
use Dom\Text;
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

class PemantauanRisikoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->relationship('kertasKerja')
                    ->schema([
                        Select::make('id_kegiatan')
                            ->label('Kegiatan')
                            ->options(Kegiatan::query()->pluck('nama_kegiatan', 'id'))
                            ->disabled(),
                        Select::make('id_risiko')
                            ->label('Risiko')
                            ->options(Risiko::query()->pluck('nama_risiko', 'id'))
                            ->disabled(),
                    ]),
                TextInput::make('daftar_rtp')
                    ->label('Daftar RTP')
                    ->disabled(), // Tidak bisa diedit
                Repeater::make('Pemantauan RTP')
                    ->Label('Pemantauan RTP')
                    ->relationship('KertasKerjaPemantauan')
                    ->maxItems(4) // batasi maksimal 4 item
                    ->schema([
                        Hidden::make('id')->disabled(),
                        Hidden::make('id_kertas_kerjas_lanjutans')->default(fn($get) => $get('id')),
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
            ->columns(1);
    }
}
