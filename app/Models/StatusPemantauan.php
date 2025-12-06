<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusPemantauan extends Model
{
    //
    protected $table = 'status_pemantauans';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'id_kertas_kerjas_pemantauans',
        'tw_I',
        'tw_II',
        'tw_III',
        'tw_IV'
    ];
    public function kertasKerjapPemantauan(): BelongsTo
    {
        return $this->belongsTo(KertasKerjaPemantauan::class, 'id_kertas_kerjas_pemantauans');
    }
}
