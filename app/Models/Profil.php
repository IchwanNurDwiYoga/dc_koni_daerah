<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Profil extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $table = 'profil';

    const AGE_FORMAT = '%y TAHUN, %m BULAN, %d HARI';
    const FORMAT_USIA = '%y';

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
        'no_bpjs_kesehatan',
        'no_bpjs_ketenagakerjaan',
        'ukuran_baju',
        'ukuran_sepatu',
        'ukuran_training_spek',
        'ukuran_baju_kaos',
        'ukuran_topi',
        'ukuran_celana_training',
        'ukuran_jaket_training',
        'alamat_domisili'
    ];

    protected $casts = [
        'tanggal_lahir'  => 'date:Y-m-d',
    ];
    //
    protected $appends = [
        'foto_image',
        'foto_ktp_image',
        'fullname',
        'usia',
        'usia_tahun'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable();
        // Chain fluent methods for configuration options
    }


    // /* TODO:  <14-12-23, mengubah penyimpanan menjadi Storage, supaya bisa di append ketika foto tidak ada maka menggunakan default foto> */
    protected function fotoImage() : Attribute{
        return new Attribute(
            get : function(){
                if (empty($this->foto)) {
                    return asset('assets/img/profil.png');
                }
                if(Storage::exists('public/'. $this->foto)){
                    return Storage::url($this->foto);
                }
                return asset('assets/img/profil.png');
            }
        );
    }

    protected function fotoKtpImage() : Attribute{
        return new Attribute(
            get : function(){
                if (empty($this->foto_ktp)) {
                    return asset('assets/img/ktp.png');
                }
                if(Storage::exists('public/'. $this->foto_ktp)){
                    return Storage::url($this->foto_ktp);
                }
                return asset('assets/img/ktp.png');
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

    protected function usia() : Attribute{
        return new Attribute(
            get : function(){
                if(empty($this->tanggal_lahir)){
                    return 'Data Tanggal dan Tahun Lahir Belum Ditambahkan';
                }
                return Carbon::parse($this->tanggal_lahir)->diff(now())->format(self::AGE_FORMAT);
            }
        );
    }

    protected function usiaTahun() : Attribute{
        return new Attribute(
            get : function(){
                if(empty($this->tanggal_lahir)){
                    return 'Data Tanggal dan Tahun Lahir Belum Ditambahkan';
                }
                return Carbon::parse($this->tanggal_lahir)->diff(now())->format(self::FORMAT_USIA);
            }
        );
    }



    public function atlet()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function pemeriksaanFisik()
    {
        return $this->hasMany(PemeriksaanFisik::class);
    }

    public function pengurus_koni()
    {
        return $this->hasMany(PengurusKoni::class);
    }

    public function pengurus_cabor()
    {
        return $this->hasMany(PengurusProvinsiCabor::class);
    }

    public static function pendidikanTerakhir(): array
    {
        return [
            'SD',
            'SMP',
            'SMA',
            'S1',
            'S2',
            'S3'
        ];
    }

    public function peserta()
    {
        return $this->hasMany(PesertaEvent::class);
    }

    Public Function monev()
    {
        return $this->hasMany(MonevFisikAtlet::class);
    }
}
