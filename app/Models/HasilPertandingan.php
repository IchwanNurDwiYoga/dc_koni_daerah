<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPertandingan extends Model
{
    use HasFactory;
    protected $table = 'hasil_pertandingan';
    protected $fillable =[
        'jadwal_id',
        'cabor_id',
        'event_id',
        'nomor_id',
        'babak',
        'medali',
        'peringkat'
    ];

    Public Function jadwal()
    {
        return $this->belongsTo(JadwalPertandingan::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    Public Function nomorPertandingan()
    {
        return $this->belongsTo(NomorPertandingan::class);
    }

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }
}
