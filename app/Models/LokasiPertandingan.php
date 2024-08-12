<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiPertandingan extends Model
{
    use HasFactory;
    protected $table = 'lokasi_pertandingan';
    protected $fillable = [
        'cabor_id',
        'event_id',
        'venue_id',
        'nomor_id'
    ];

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function venue()
    {
        return $this->belongsTo(VenueEvent::class);
    }

    Public Function nomor()
    {
        return $this->belongsTo(NomorPertandingan::class);
    }

    public static function getByRoleCabor()
    {
        $var = self::query();

        $caborId = Cabor::getIdByRole();

        if ($caborId > 0) {
            /*
             * Get Cabor ID
             * and filter it
             */
            $var = $var
                ->where('cabor_id', $caborId);
        } else if ($caborId === 0) {
            /*
             * return empty data
             */
            $var = $var->limit(0);
        }
        return $var;
    }
}
