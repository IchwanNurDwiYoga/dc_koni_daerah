<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengurusProvinsiCabor extends Model
{
    use HasFactory;

    protected $table = 'pengurus_provinsi_cabor';

    protected $fillable = [
        'nama',
        'nik',
        'jabatan',
        'masa_bakti',
        'alamat',
        'foto',
        'foto_ktp',
        'cabor_id'
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }
}
