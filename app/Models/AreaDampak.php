<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AreaDampak extends Model
{
    //
    protected $table = 'area_dampak';
    protected $primaryKey = 'id';

    protected $fillable = ['nama_area'];

    public function kertasKerja(): HasMany
    {
        return $this->hasMany(KertasKerja::class);
    }
}
