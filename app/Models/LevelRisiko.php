<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LevelRisiko extends Model
{
    //
    protected $table = 'level_risiko';
    protected $primaryKey = 'level_risiko';

    protected $fillable = ['nama_level', 'id_kemungkinan', 'id_dampak', 'tindakan'];
    public function dampak(): HasOne
    {
        return $this->hasOne(LevelDampak::class, 'id');
    }
    public function kemungkinan(): HasOne
    {
        return $this->hasOne(LevelKemungkinan::class, 'id');
    }
    public function kertasKerja(): HasMany
    {
        return $this->hasMany(KertasKerja::class);
    }
    public function kertasKerjaLanjutan(): HasMany
    {
        return $this->hasMany(KertasKerjaLanjutan::class);
    }
}
