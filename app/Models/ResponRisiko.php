<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResponRisiko extends Model
{
    //
    protected $table = 'respon_risikos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_respons'
    ];
}
