<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class CaborPeserta extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'cabor_peserta_event';
    protected $fillable = [
        'event_id',
        'cabor_id',
        'target_medali_cabor',
        'target_medali_tim_ahli',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public static function getByRoleCabor()
    {
        $cabor = self::query();

        $caborId = Cabor::getIdByRole();

        if ($caborId > 0) {
            /*
             * Get Cabor ID
             * and filter it
             */
            $cabor = $cabor
                ->where('cabor_id', $caborId);
        } else if ($caborId === 0) {
            /*
             * return empty data
             */
            $cabor = $cabor->limit(0);
        }
        return $cabor;
    }

    function hasilPertandingan()
    {
        return $this->hasMany(HasilPertandingan::class, 'cabor_id', 'cabor_id');
    }
}
