<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Atlet extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $table = 'atlet';

    protected $fillable = [
        'profil_id',
        'status_keatletan',
        'provinsi_latihan',
        'kabupaten_latihan',
        'cabor_id',
        'pelatih_id',
        'kondisi_kesehatan',
        'is_aktif'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    public function cabor(): BelongsTo
    {
        return $this->belongsTo(Cabor::class);
    }
    public function pelatih(): BelongsTo
    {
        return $this->belongsTo(Pelatih::class);
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class);
    }

    public function profil(): BelongsTo
    {
        return $this->belongsTo(Profil::class);
    }

    public function diklat()
    {
        return $this->hasMany(Diklat::class);
    }

    public function pembinaan()
    {
        return $this->hasMany(Pembinaan::class);
    }

    public static function getByRoleCabor()
    {
        $atlet = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $atlet = $atlet
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $atlet = $atlet->limit(0);
        }
        return $atlet;
    }

    public function peserta()
    {
        return $this->hasMany(PesertaEvent::class);
    }
}
