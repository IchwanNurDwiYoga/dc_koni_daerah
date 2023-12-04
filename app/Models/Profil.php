<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    use HasFactory;

    protected $table = 'profil';

    protected $fillable = [
        'nama',
        'gelar_depan',
        'gelar_belakang',
        'jabatan',
        'nik',
        'no_kk',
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
    ];

    public function atlet()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function pengurus_koni()
    {
        return $this->hasMany(PengurusKoni::class);
    }

    public function pengurus_cabor()
    {
        return $this->hasMany(PengurusProvinsiCabor::class);
    }

    // protected static function boot()
    // {
    //     parent::boot();
    //
    //     static::deleting(function ($profil) {
    //         $profil->atlet()->delete();
    //         $profil->pengurus_koni()->delete();
    //         $profil->pengurus_cabor()->delete();
    //     });
    // }
}
