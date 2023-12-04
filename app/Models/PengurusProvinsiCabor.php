<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengurusProvinsiCabor extends Model
{
    use HasFactory;

    protected $table = 'pengurus_provinsi_cabor';

    protected $fillable = [
        'cabor_id',
        'profil_id',
        'masa_bakti',
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function profil()
    {
        return $this->belongsTo(Profil::class);
    }
}
