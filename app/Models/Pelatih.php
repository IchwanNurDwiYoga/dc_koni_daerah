<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pelatih extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'pelatih';

    protected $fillable = [
        'profil_id',
        'cabor_id',
        'email',
        'is_aktif'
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

    public function profil()
    {
        return $this->belongsTo(Profil::class);
    }
    public function diklat(): HasMany
    {
        return $this->hasMany(Diklat::class, 'peserta_id');
    }

    public static function getByRoleCabor()
    {
        $pelatih = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $pelatih = $pelatih
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $pelatih = $pelatih->limit(0);
        }
        return $pelatih;
    }
}
