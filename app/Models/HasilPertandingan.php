<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPertandingan extends Model
{
    use HasFactory;
    protected $table = 'hasil_pertandingan';
    protected $fillable =[
        'jadwal_id',
        'cabor_id',
        'event_id',
        'venue_id',
        'nomor_id',
        'babak',
        'medali',
        'peringkat',
        'laga',
        'satuan',
        'hasil',
        'atlet',
        'menang_kalah',
        'created_by',
        'updated_by'
    ];

    Public Function jadwal()
    {
        return $this->belongsTo(JadwalPertandingan::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    Public Function nomor()
    {
        return $this->belongsTo(NomorPertandingan::class, 'nomor_id');
    }

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function venue()
    {
        return $this->belongsTo(VenueEvent::class);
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

    function CaborPeserta()
    {
        return $this->belongsTo(CaborPeserta::class, 'cabor_id', 'cabor_id');
    }
}
