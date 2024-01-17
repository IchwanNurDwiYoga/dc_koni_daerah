<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diklat extends Model
{
    protected $table = 'diklat';

    protected $fillable = [
        'peserta_id',
        'kegiatan',
        'tanggal',
        'durasi',
        'satuan_durasi',
        'lokasi',
        'keterangan',
        'status_peserta'
    ];

    protected $casts = [
        'durasi' => 'int',
        'tanggal' => 'date'
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }
}
