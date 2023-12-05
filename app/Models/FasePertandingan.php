<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasePertandingan extends Model
{
    protected $table = 'fase_pertandingan';

    protected $fillable = [
        'fase',
    ];

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }
}
