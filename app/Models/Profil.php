<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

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

    protected $appends = [
        'foto_image',
        'fullname'
    ];


    // /* TODO:  <14-12-23, mengubah penyimpanan menjadi Storage, supaya bisa di append ketika foto tidak ada maka menggunakan default foto> */
    protected function fotoImage() : Attribute{
        return new Attribute(
            get : function(){
                if (empty($this->foto)) {
                    return asset('/img/profil.png');
                }
                if(Storage::exists($this->foto)){
                    return Storage::url($this->foto);
                }
                return asset('/img/profil.png');
            }
        );
    }

    protected function fullname() : Attribute{
        return new Attribute(
            get : function(){
                $fullname = $this->nama;
                if(!empty($this->gelar_depan)){
                    $fullname = $this->gelar_depan.'. '.$fullname;
                }
                if(!empty($this->gelar_belakang)){
                    $fullname = $fullname.', '.$this->gelar_belakang;
                }
                return $fullname;
            }
        );
    }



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
