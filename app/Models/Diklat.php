<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diklat extends Model
{
    protected $table = 'diklat';

    protected $fillable = [
        'atlet_id',
        'kegiatan',
        'tanggal',
        'durasi',
        'satuan_durasi',
        'lokasi',
        'keterangan'

    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }
}
