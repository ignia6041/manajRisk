<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriRisiko extends Model
{
    //
    protected $table = 'kategori_risikos';
    protected $primaryKey = 'id';

    protected $fillable = ['nama_kategori', 'deskripsi_kategori'];

    public function kategoriRisiko(): HasMany
    {
        return $this->hasMany(KategoriRisiko::class);
    }
}
