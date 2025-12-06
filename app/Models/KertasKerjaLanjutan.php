<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KertasKerjaLanjutan extends Model
{
    //
    protected $table = 'kertas_kerja_lanjutans';
    protected $primaryKey = 'id';

    // public $incrementing = true; // harus true agar id auto incremen
    public $timestamps = false;
    protected $fillable = [
        'id_kertas_kerjas',
        'daftar_rtp',
        'target_output_rtp',
        'id_penanggungjawab',
        'target_waktu_rtp'
    ];
    public function dataPegawai(): BelongsTo
    {
        return $this->belongsTo(DataPegawai::class, 'id_penanggungjawab');
    }
    public function kertasKerja(): BelongsTo
    {
        return $this->belongsTo(KertasKerja::class, 'id_kertas_kerjas');
    }
    public function KertasKerjaPemantauan(): HasMany
    {
        return $this->hasMany(KertasKerjaPemantauan::class, 'id_kertas_kerjas_lanjutans', 'id');
    }
}
