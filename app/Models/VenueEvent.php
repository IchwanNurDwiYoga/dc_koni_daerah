<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenueEvent extends Model
{
    use HasFactory;
    protected $fillable = [
        'event_id',
        'nama_venue',
        'provinsi',
        'kabupaten',
        'lokasi_map',
    ];

    Public Function jadwalPertandingan()
    {
        return $this->hasMany(JadwalPertandingan::class);
    }

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function lokasiPertandingan()
    {
        return $this->hasMany(LokasiPertandingan::class);
    }

    Public Function hasilPertandingan()
    {
        return $this->hasMany(HasilPertandingan::class);
    }
}
