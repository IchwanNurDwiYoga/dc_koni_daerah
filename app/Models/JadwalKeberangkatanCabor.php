<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKeberangkatanCabor extends Model
{
    use HasFactory;
    protected $table = 'jadwal_keberangkatan_cabor';
    protected $fillable = [
        'cabor_id',
        'event_id',
        'tanggal_berangkat',
        'tanggal_pulang'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }
}
