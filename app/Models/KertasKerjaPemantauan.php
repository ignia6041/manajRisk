<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KertasKerjaPemantauan extends Model
{
    //
    protected $table = 'kertas_kerja_pemantauans';
    protected $primaryKey = 'id';
    public $timestamps = false;
    // public $incrementing = true; // harus true agar id auto incremen
    // protected $keyType = 'int'; // tipe id int (integer)

    protected $fillable = [
        // 'id_kertas_kerjas',
        'id_kertas_kerjas_lanjutans',
        'realisasi_rtp',
        'realisasi_output_rtp',
        'realisasi_waktu_rtp',
        'bukti_dukung_rtp',
        'id_level_dampak_residual_harapan',
        'id_level_kemungkinan_residual_harapan',
        'id_level_risiko_residual_harapan',
        'keterangan_rtp',
        'daftar_rtp_lanjutan',
        'triwulan',
        // 'created_at',
        'disetujui_oleh'
    ];
    public function kertasKerjaLanjutan(): BelongsTo
    {
        return $this->belongsTo(KertasKerjaLanjutan::class, 'id_kertas_kerjas_lanjutans');
    }


    public function persetujuanPegawai(): HasOne
    {
        return $this->hasOne(DataPegawai::class, 'id');
    }
    public function levelRisikoResidualHarapan(): BelongsTo
    {
        return $this->belongsTo(LevelRisiko::class, 'id_level_risiko_residual_harapan');
    }
    public function levelDampakResidualHarapan(): BelongsTo
    {
        return $this->belongsTo(LevelDampak::class, 'id_level_dampak_residual_harapan');
    }
    public function levelKemungkinanResidualHarapan(): BelongsTo
    {
        return $this->belongsTo(LevelKemungkinan::class, 'id_level_kemungkinan_residual_harapan');
    }
    public function statusPemantauan(): HasOne
    {
        return $this->hasOne(StatusPemantauan::class, 'id');
    }
}
