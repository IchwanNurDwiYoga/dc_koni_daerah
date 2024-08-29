<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKeberangkatanCabor extends Model
{
    use HasFactory;
    protected $table = 'jadwal_keberangkatan_cabor';
    protected $fillable = [
        'cabor_id',
        'event_id',
        'tanggal_berangkat',
        'tanggal_pulang',
        'rute_berangkat',
        'rute_pulang',
        'rute_transit_berangkat',
        'rute_transit_pulang',
        'kendaraan_berangkat',
        'kendaraan_pulang',
        'kendaraan_transit_berangkat',
        'kendaraan_transit_pulang',
        'keterangan',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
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
