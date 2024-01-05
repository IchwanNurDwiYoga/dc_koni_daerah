<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diklat extends Model
{
    protected $table = 'diklat';

    protected $fillable = [
        'wasit_id',
        'kegiatan',
        'tanggal',
        'durasi',
        'satuan_durasi',
        'lokasi',
        'keterangan'
    ];

    public function wasit()
    {
        return $this->belongsTo(Wasit::class);
    }
}
