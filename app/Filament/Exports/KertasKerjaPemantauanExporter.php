<?php

namespace App\Filament\Exports;

use App\Models\KertasKerjaPemantauan;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class KertasKerjaPemantauanExporter extends Exporter
{
    protected static ?string $model = KertasKerjaPemantauan::class;
    protected int $rowIndex = 0;
    public static function getColumns(): array
    {
        return [
            ExportColumn::make('index')
                ->label('No')
                ->formatStateUsing(function ($state, $record, $exporter) {
                    // Increment index setiap row di-export
                    return ++$exporter->rowIndex;
                }),
            // ExportColumn::make('id_kertas_kerjas_lanjutans'),
            ExportColumn::make('realisasi_rtp'),
            ExportColumn::make('realisasi_output_rtp'),
            ExportColumn::make('realisasi_waktu_rtp'),
            ExportColumn::make('bukti_dukung_rtp'),
            ExportColumn::make('levelRisikoResidualHarapan.nama_level'),
            ExportColumn::make('levelDampakResidualHarapan.nama_level'),
            ExportColumn::make('levelKemungkinanResidualHarapan.level_Risiko'),
            ExportColumn::make('keterangan_rtp'),
            ExportColumn::make('daftar_rtp_lanjutan'),
            ExportColumn::make('triwulan'),
            // ExportColumn::make('created_at'),
            ExportColumn::make('kertasKerjaLanjutan.kertasKerja.disetujuiOleh.nama_pegawai')->label('Pejabat Pembuat Persetujuan'),
            // ExportColumn::make('disetujui_oleh'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your kertas kerja pemantauan export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
