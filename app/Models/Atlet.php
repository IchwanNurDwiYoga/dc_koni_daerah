<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Atlet extends Model
{
    use HasFactory;

    protected $table = 'atlet';

    protected $fillable = [
        'id',
        'nama',
        'nik',
        'nomor_kartu_keluarga',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'status',
        'agama',
        'pekerjaan',
        'tinggi',
        'berat',
        'kondisi_kesehatan',
        'email',
        'nomor_hp',
        'alamat',
        'kabupaten',
        'provinsi',
        'pendidikan_terakhir',
        'golongan_darah',
        'foto',
        'foto_ktp',
        'cabor_id',
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }
}
