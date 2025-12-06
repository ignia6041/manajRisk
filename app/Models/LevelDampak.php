<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LevelDampak extends Model
{
    //
    protected $table = 'level_dampak';
    protected $primaryKey = 'id';

    protected $fillable = ['nama_level', 'deskripsi_level', 'persentase_dampak'];
    public function risiko(): BelongsTo
    {
        return $this->belongsTo(LevelRisiko::class);
    }
    public function kertasKerja(): BelongsTo
    {
        return $this->belongsTo(KertasKerja::class);
    }
}
