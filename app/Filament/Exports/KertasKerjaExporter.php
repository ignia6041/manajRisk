<?php

namespace App\Filament\Exports;

use App\Models\KertasKerja;
use App\Models\KertasKerjaLanjutan;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class KertasKerjaExporter extends Exporter
{
    protected static ?string $model = KertasKerja::class;
    protected int $rowIndex = 0;
    public static function getColumns(): array
    {
        return [
            // ExportColumn::make('id')
            //     ->label('ID'),
            ExportColumn::make('index')
                ->label('No')
                ->formatStateUsing(function ($state, $record, $exporter) {
                    // Increment index setiap row di-export
                    return ++$exporter->rowIndex;
                }),
            ExportColumn::make('created_at')
                ->label('Tanggal Registrasi'),
            ExportColumn::make('satuanKerja.nama_satker')
                ->label('Satuan Kerja'),
            ExportColumn::make('timKerja.nama_tim')
                ->label('Tim Kerja'),
            ExportColumn::make('kegiatan.nama_kegiatan')
                ->label('Kegiatan'),
            ExportColumn::make('prosesBisnis.nama_proses')
                ->label('Proses Bisnis'),
            ExportColumn::make('sasaranKegiatan.deskripsi_sasaran')
                ->label('Sasaran Strategis'),
            ExportColumn::make('output'),
            ExportColumn::make('risiko.nama_risiko')
                ->label('Risiko'),
            ExportColumn::make('penyebab'),
            ExportColumn::make('dampak'),
            ExportColumn::make('kategoriRisiko.nama_kategori')
                ->label('Kategori Risiko'),
            ExportColumn::make('areaDampak.nama_area')
                ->label('Area Dampak'),
            ExportColumn::make('jenis_risiko')
                ->label('Jenis Risiko'),
            ExportColumn::make('sumber'),
            ExportColumn::make('levelKemungkinanAktual.nama_level')->label('Level Kemungkinan Aktual'),
            ExportColumn::make('levelDampakAktual.nama_level')->label('Level Dampak Aktual'),
            ExportColumn::make('levelRisikoAktual.level_risiko')->label('Level Risiko Aktual'),
            ExportColumn::make('pengendalian_mitigasi')->label('Pengendalian'),
            ExportColumn::make('efektivitas'),
            ExportColumn::make('levelKemungkinanResidual.nama_level')->label('Level Kemungkinan Residual'),
            ExportColumn::make('levelDampakResidual.nama_level')->label('Level Dampak Residual'),
            ExportColumn::make('levelRisikoResidual.level_risiko')->label('Level Risiko Residual'),
            ExportColumn::make('selera_risiko')->label('Selera Risiko'),
            ExportColumn::make('responRisiko.nama_respons')->label('Respons Risiko'),
            ExportColumn::make('kertasKerjaLanjutan.daftar_rtp')->label('Daftar RTP'),
            ExportColumn::make('kertasKerjaLanjutan.target_output_rtp')->label('Target Output RTP'),
            ExportColumn::make('kertasKerjaLanjutan.target_waktu_rtp')->label('Target Waktu RTP'),
            ExportColumn::make('kertasKerjaLanjutan.dataPegawai.nama_pegawai')->label('Penanggungjawab RTP'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.realisasi_rtp')->label('Realisasi RTP'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.realisasi_output_rtp')->label('Realisasi Output RTP'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.realisasi_waktu_rtp')->label('Realisasi Waktu RTP'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.bukti_dukung_rtp')->label('Bukti Dukung RTP'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.levelKemungkinanResidualHarapan.nama_level')->label('Level Kemungkinan Residual Harapan'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.levelDampakResidualHarapan.nama_level')->label('Level Dampak Residual Harapan'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.levelRisikoResidualHarapan.level_risiko')->label('Level Risiko Residual Harapan'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.daftar_rtp_lanjutan')->label('Daftar RTP Lanjutan'),
            ExportColumn::make('kertasKerjaLanjutan.KertasKerjaPemantauan.triwulan')->label('Triwulan RTP'),

            ExportColumn::make('status_persetujuan')->label('Status Persetujuan'),
            ExportColumn::make('disetujuiOleh.nama_pegawai')->label('Pejabat Pembuat Persetujuan'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your kertas kerja export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
