<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SasaranKegiatan extends Model
{
    //

    public function sasaranStrategis(): BelongsTo
    {
        return $this->belongsTo(SasaranStrategis::class, 'id_sasaran_strategis');
    }
    protected $table = 'sasaran_kegiatans';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'deskripsi_sasaran',
        'id_sasaran_strategis'
    ];
}
