<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PesertaEvent extends Model
{
    use HasFactory, LogsActivity;
    protected $table = 'peserta_event';
    protected $fillable = ['event_id', 'atlet_id', 'profil_id'];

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

    Public Function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }

    Public Function profil()
    {
        return $this->belongsTo(Profil::class);
    }
    public static function getByRoleCabor()
    {
        $peserta = self::query();

        $caborId = Cabor::getIdByRole();

        if ($caborId > 0) {
            /*
             * Get Cabor ID
             * and filter it
             */
            $peserta = $peserta
                ->where('cabor_id', $caborId);
        } else if ($caborId === 0) {
            /*
             * return empty data
             */
            $peserta = $peserta->limit(0);
        }
        return $peserta;
    }
}
