<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';

    protected $fillable = [
        'nama',
        'jenis',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'foto',
    ];

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function nomor_pertandingan()
    {
        return $this->hasMany(NomorPertandingan::class);
    }

}
