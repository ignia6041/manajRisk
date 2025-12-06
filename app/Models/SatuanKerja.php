<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SatuanKerja extends Model
{
    //
    protected $table = 'satuan_kerjas';
    protected $primaryKey = 'id';

    protected $fillable = ['kode_satker', 'nama_satker'];

    public function kertasKerja(): HasMany
    {
        return $this->hasMany(KertasKerja::class);
    }
    public function timKerja(): HasMany
    {
        return $this->hasMany(TimKerja::class);
    }
    public function dataPegawai(): HasMany
    {
        return $this->hasMany(DataPegawai::class);
    }
}
