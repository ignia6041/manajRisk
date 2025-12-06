<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneOrMany;

class DataPegawai extends Model
{
    //
    public function kertasKerjaLanjutan(): HasOneOrMany
    {
        return $this->hasMany(KertasKerjaLanjutan::class);
    }
    public function timKerja(): HasOneOrMany
    {
        return $this->hasMany(TimKerja::class, 'id_ketua_tim', 'id');
    }
    public function kertasKerja(): HasOneOrMany
    {
        return $this->hasMany(KertasKerja::class);
    }
    public function satuanKerja(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'id_satker');
    }
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    protected $table = 'data_pegawai';
    protected $primaryKey = 'id';

    protected $fillable = ['nip_lama', 'nip_baru', 'nama_pegawai', 'username_pegawai', 'id_satker'];
}
