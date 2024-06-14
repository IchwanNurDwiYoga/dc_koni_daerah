<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prestasi extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'prestasi';

    protected $fillable = [
        'atlet_id',
        'cabor_id',
        'event_id',
        'nomor_pertandingan_id',
        'medali',
        'fase_id',
        'is_verified',
        'pelatih_id',
        'peringkat_atlet',
        'peringkat_lawan',
        'capaian_atlet',
        'capaianl_lawan',
        'satuan',
        'bukti_prestasi',
        'hasil_pertandingan',
    ];

    protected $casts = [
        'atlet_id' => 'array',
        'is_verified' => 'boolean'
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

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function nomor_pertandingan()
    {
        return $this->belongsTo(NomorPertandingan::class);
    }

    public function fase()
    {
        return $this->belongsTo(FasePertandingan::class);
    }

    public static function getByRoleCabor()
    {
        $prestasi = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $prestasi = $prestasi
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $prestasi = $prestasi->limit(0);
        }
        return $prestasi;
    }

    Public Function pelatih()
    {
        return $this->belongsTo(Pelatih::class);
    }
}
