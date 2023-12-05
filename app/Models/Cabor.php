<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabor extends Model
{
    use HasFactory;

    protected $table = 'cabor';

    protected $fillable = [
        'nama',
        'alamat',
        'kontak',
        'nomor_sk',
        'tanggal_sk',
        'masa_bakti',
        'foto',
        'tipe'
    ];

    public function pengurus_provinsi_cabor()
    {
        return $this->hasMany(PengurusProvinsiCabor::class);
    }

    public function pelatih()
    {
        return $this->hasMany(Pelatih::class);
    }

    public function wasit()
    {
        return $this->hasMany(Wasit::class);
    }

    public function atlet()
    {
        return $this->hasMany(Atlet::class);
    }

    public function nomor_pertandingan()
    {
        return $this->hasMany(NomorPertandingan::class);
    }
}
