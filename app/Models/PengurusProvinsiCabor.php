<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PengurusProvinsiCabor extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'pengurus_provinsi_cabor';

    protected $fillable = [
        'cabor_id',
        'profil_id',
        'masa_bakti',
        'jabatan'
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
    public static function getByRoleCabor()
    {
        $pengurusCabor = self::query();

        $caborId = Cabor::getIdByRole();

        if ($caborId > 0) {
            /*
             * Get Cabor ID
             * and filter it
             */
            $pengurusCabor = $pengurusCabor
                ->where('cabor_id', $caborId);
        } else if ($caborId === 0) {
            /*
             * return empty data
             */
            $pengurusCabor = $pengurusCabor->limit(0);
        }
        return $pengurusCabor;
    }
}
