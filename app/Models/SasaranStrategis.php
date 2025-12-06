<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SasaranStrategis extends Model
{
    //
    protected $table = 'sasaran_strategis';
    protected $primaryKey = 'id';

    protected $fillable = ['periode', 'deskripsi_sasaran'];

    // public function sasaranKegiatan(): HasMany
    // {
    //     return $this->hasMany(SasaranKegiatan::class, 'id');
    // }
}
