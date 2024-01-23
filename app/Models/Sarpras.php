<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sarpras extends Model
{
    use HasFactory;

    protected $table = 'sarana_prasarana';

    protected $fillable = [
        'nama',
        'tahun_pengadaan',
        'jumlah',
        'kondisi_baik',
        'kondisi_rusak',
        'cabor_id'
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }
}
