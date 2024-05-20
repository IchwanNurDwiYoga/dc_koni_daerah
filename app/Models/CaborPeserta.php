<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaborPeserta extends Model
{
    use HasFactory;

    protected $table = 'cabor_peserta_event';
    protected $fillable = [
        'event_id',
        'cabor_id'
    ];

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
}
