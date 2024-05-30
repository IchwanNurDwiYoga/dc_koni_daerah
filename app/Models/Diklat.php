<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diklat extends Model
{
    protected $table = 'diklat';

    protected $fillable = [
        'peserta_id',
        'cabor_id',
        'kegiatan',
        'tanggal',
        'durasi',
        'satuan_durasi',
        'lokasi',
        'keterangan',
        'status_peserta',
        'bukti_sertifikat',
    ];

    protected $casts = [
        'durasi' => 'int',
        // 'tanggal' => 'date'
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public static function getByRoleCabor()
    {
        $diklat = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $diklat = $diklat
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $diklat = $diklat->limit(0);
        }
        return $diklat;
    }
}
