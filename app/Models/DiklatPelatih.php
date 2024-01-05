<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diklat extends Model
{
    protected $table = 'diklat_pelatih';

    protected $fillable = [
        'pelatih_id',
        'kegiatan',
        'tanggal',
        'durasi',
        'satuan_durasi',
        'lokasi',
        'keterangan'
    ];

    public function pelatih()
    {
        return $this->belongsTo(Pelatih::class);
    }
}
