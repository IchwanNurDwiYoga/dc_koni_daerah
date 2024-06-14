<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Sarpras extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'sarana_prasarana';

    protected $fillable = [
        'nama',
        'tahun_pengadaan',
        'jumlah',
        'kondisi_baik',
        'kondisi_rusak',
        'butuh_perbaikan',
        'jenis_aset',
        'sumber_dana',
        'cabor_id'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public static function getByRoleCabor()
    {
        $sarpras = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $sarpras = $sarpras
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $sarpras = $sarpras->limit(0);
        }
        return $sarpras;
    }

}
