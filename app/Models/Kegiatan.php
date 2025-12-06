<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    //
    protected $table = 'kegiatans';
    protected $primaryKey = 'id';
    public $timestamps = false;


    protected $fillable = ['nama_kegiatan'];

    public function KertasKerja(): HasMany
    {
        return $this->hasMany(KertasKerja::class);
    }
}
