<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Risiko extends Model
{
    //
    protected $table = 'risikos';
    protected $primaryKey = 'id';

    protected $fillable = ['nama_risiko', 'updated_at'];
    public function KertasKerja(): HasOne
    {
        return $this->hasOne(KertasKerja::class, 'id_risiko', 'id');
    }
}
