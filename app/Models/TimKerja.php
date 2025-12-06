<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneOrMany;

class TimKerja extends Model
{
    //
    protected $table = 'tim_kerjas';
    protected $primaryKey = 'id';

    protected $fillable = ['nama_tim', 'id_ketua_tim', 'id_satker'];

    public function kertasKerja(): HasMany
    {
        return $this->HasMany(KertasKerja::class);
    }
    public function ketuaTim(): BelongsTo
    {
        return $this->belongsTo(DataPegawai::class, 'id_ketua_tim');
    }
    public function satuanKerja(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'id_satker');
    }
}
