<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    use HasFactory;
    protected $table = 'penginapan';
    protected $fillable = [
        "cabor_id",
        "event_id",
        "nama_penginapan",
        "provinsi",
        "kabupaten",
        "alamat_lengkap",
        "lokasi_map",
        "keterangan",
    ];

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }

}
