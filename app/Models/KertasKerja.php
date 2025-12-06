<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KertasKerja extends Model
{
    //

    protected $table = 'kertas_kerjas';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_tim_kerja',
        'id_kegiatan',
        'output',
        'id_risiko',
        'id_proses_bisnis',
        'tahun',
        'id_sasaran_kegiatan',
        'jenis_risiko',
        'id_satker',
        'sumber',
        'id_kategori',
        'penyebab',
        'dampak',
        'id_area_dampak',
        'id_level_kemungkinan_aktual',
        'id_level_dampak_aktual',
        'id_level_risiko_aktual',
        'pengendalian_mitigasi',
        'efektivitas',
        'id_level_dampak_residual',
        'id_level_kemungkinan_residual',
        'id_level_risiko_residual',
        'selera_risiko',
        'id_respon_risiko',
        // 'id_kertas_kerja_lanjutans',
        'status_persetujuan',
        'disetujui_oleh',
        'created_at'
    ];

    public function disetujuiOleh(): BelongsTo
    {
        return $this->belongsTo(DataPegawai::class, 'disetujui_oleh');
    }
    public function satuanKerja(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'id_satker');
    }
    public function risiko(): BelongsTo
    {
        return $this->belongsTo(Risiko::class,  'id_risiko');
    }
    public function areaDampak(): BelongsTo
    {
        return $this->belongsTo(AreaDampak::class, 'id_area_dampak');
    }
    public function responRisiko(): BelongsTo
    {
        return $this->belongsTo(ResponRisiko::class, 'id_respon_risiko');
    }
    public function prosesBisnis(): BelongsTo
    {
        return $this->belongsTo(ProsesBisnis::class, 'id_proses_bisnis');
    }
    public function sasaranKegiatan(): BelongsTo
    {
        return $this->belongsTo(SasaranKegiatan::class, 'id_sasaran_kegiatan');
    }
    public function kertasKerjaLanjutan(): HasOne
    {
        return $this->hasOne(KertasKerjaLanjutan::class, 'id_kertas_kerjas', 'id');
    }
    public function dataPegawai(): HasOne
    {
        return $this->hasOne(DataPegawai::class, 'id');
    }
    public function timKerja(): BelongsTo
    {
        return $this->belongsTo(TimKerja::class, 'id_tim_kerja');
    }


    public function kategoriRisiko(): BelongsTo
    {
        return $this->belongsTo(KategoriRisiko::class, 'id_kategori');
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }
    public function levelRisikoAktual(): BelongsTo
    {
        return $this->belongsTo(LevelRisiko::class, 'id_level_risiko_aktual');
    }
    public function levelKemungkinanAktual(): BelongsTo
    {
        return $this->belongsTo(LevelKemungkinan::class, 'id_level_kemungkinan_aktual');
    }
    public function levelDampakAktual(): BelongsTo
    {
        return $this->belongsTo(LevelDampak::class, 'id_level_dampak_aktual');
    }
    public function levelRisikoResidual(): BelongsTo
    {
        return $this->belongsTo(LevelRisiko::class, 'id_level_risiko_residual');
    }
    public function levelKemungkinanResidual(): BelongsTo
    {
        return $this->belongsTo(LevelKemungkinan::class, 'id_level_kemungkinan_residual');
    }
    public function levelDampakResidual(): BelongsTo
    {
        return $this->belongsTo(LevelDampak::class, 'id_level_dampak_residual');
    }
}
