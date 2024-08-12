<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class NomorPertandingan extends Model
{

    use LogsActivity;

    protected $table = 'nomor_pertandingan';

    protected $fillable = [
        'event_id',
        'cabor_id',
        'nomor',
        'gender',
        'keterangan'
    ];

    const GENDER = [
        'PUTRA',
        'PUTRI',
        'TERBUKA'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    public static function getGender(): array
    {
        return self::GENDER;
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }

    public static function getByRoleCabor()
    {
        $nomorPertandingan = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $nomorPertandingan = $nomorPertandingan
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $nomorPertandingan = $nomorPertandingan->limit(0);
        }
        return $nomorPertandingan;
    }

    Public Function LinkLaporanPemeriksaanFisik()
    {
        return $this->hasMany(LinkLaporanPemeriksaanFisik::class, 'nomor_pertandingan_id', 'id');
    }

    Public Function jadwal()
    {
        return $this->hasMany(JadwalPertandingan::class);
    }

    Public Function hasilPertandingan()
    {
        return $this->hasMany(HasilPertandingan::class);
    }

    Public Function lokasiPertandingan()
    {
        return $this->hasMany(LokasiPertandingan::class);
    }

}
