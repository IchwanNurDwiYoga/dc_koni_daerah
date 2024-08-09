<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Cabor extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'cabor';

    protected $fillable = [
        'nama',
        'alamat',
        'kontak',
        'nomor_sk',
        'tanggal_sk',
        'masa_bakti',
        'foto',
        'tipe',
        'file_sk'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    protected $appends = ['foto_image'];

    protected function fotoImage() : Attribute{
        return new Attribute(
            get : function(){
                if (empty($this->foto)) {
                    return asset('assets/img/koni.png');
                }
                if(Storage::exists('public/'. $this->foto)){
                    return Storage::url($this->foto);
                }
                return asset('assets/img/koni.png');
            }
        );
    }

    public function pengurus_provinsi_cabor()
    {
        return $this->hasMany(PengurusProvinsiCabor::class);
    }

    public function pelatih()
    {
        return $this->hasMany(Pelatih::class);
    }

    public function wasit()
    {
        return $this->hasMany(Wasit::class);
    }

    public function atlet()
    {
        return $this->hasMany(Atlet::class);
    }

    public function pemeriksaan_fisik()
    {
        return $this->hasMany(PemeriksaanFisik::class);
    }

    public function nomor_pertandingan()
    {
        return $this->hasMany(NomorPertandingan::class);
    }

    public function sarpras()
    {
        return $this->hasMany(Sarpras::class);
    }

    Public Function cabor_peserta_event()
    {
        return $this->hasMany(CaborPeserta::class);
    }

    Public Function linkLaporanPemeriksaanFisik()
    {
        return $this->hasMany(LinkLaporanPemeriksaanFisik::class);
    }

    public static function getByRoleCabor()
    {
        $cabor = Cabor::query();

        $caborId = self::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $cabor = $cabor
                ->where('id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $cabor->limit(0);
        }
        return $cabor;
    }

    /**
     * @return int
     * 0 -> Data not found
     * 1 -> data found
     * -1 -> show all data
     */
    public static function getIdByRole(): int
    {
        /*
         * User's roles
         */
        $roles = request()
            ->user()
            ->roles();

        /*
         * Cek apakah user memiliki role 'cabor'
         * Data harus sesuai cabor
         */
        $userRoles = $roles
            ->pluck('name')
            ->toArray();

        if(in_array('cabor', $userRoles)){
            /*
             * Cek data profil
             */
            $profilId = request()->user()->profil_id;
            $profil = Profil::query()
                ->where('id', $profilId)
                ->first();
            if(is_null($profil)){
                /*
                 * Check if user is administrator
                 */
                if(request()->user()->email == 'admin@koniriau.org'){
                    return -1;
                }
                return 0;
            }

            /*
             * Cek pengurus cabor
             */
            $pengurusCabor = PengurusProvinsiCabor::query()
                ->where('profil_id', $profilId)
                ->first();
            if(is_null($pengurusCabor)){
                return 0;
            }

            /*
             * Return cabor id
             */
            return $pengurusCabor->cabor_id;
        }
        return -1;
    }

    /**
     * Get all of the lokasiPertandingan for the Cabor
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    // public function lokasiPertandingan()
    // {
    //     return $this->hasMany(LokasiPertandingan::class);
    // }

    /**
     * Get all of the jadwalPertandingan for the Cabor
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jadwalPertandingan()
    {
        return $this->hasMany(JadwalPertandingan::class);
    }

    Public Function diklat()
    {
        return $this->hasMany(Diklat::class);
    }

    Public Function pembinaan()
    {
        return $this->hasMany(Pembinaan::class);
    }

    Public Function monevFisikAtlet()
    {
        return $this->hasMany(MonevFisikAtlet::class);
    }

    Public Function hasilPertandingan()
    {
        return $this->hasMany(HasilPertandingan::class);
    }

    Public Function JadwalKeberangkatanCabor()
    {
        return $this->hasMany(JadwalKeberangkatanCabor::class);
    }

    Public Function penginapan()
    {
        return $this->hasMany(Penginapan::class);
    }

    Public Function lokasiPertandingan()
    {
        return $this->hasMany(LokasiPertandingan::class);
    }
}
