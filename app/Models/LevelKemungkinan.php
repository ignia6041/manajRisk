<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LevelKemungkinan extends Model
{
    //
    protected $table = 'level_kemungkinan';
    protected $primaryKey = 'id';

    protected $fillable = ['nama_level', 'persentase_kemungkinan', 'jumlah_frekuensi'];

    public function risiko(): BelongsTo
    {
        return $this->belongsTo(LevelRisiko::class);
    }

    public function kertasKerja(): BelongsTo
    {
        return $this->belongsTo(KertasKerja::class);
    }
}
