<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    use HasFactory;
    protected $table = 'penginapan';
    protected $fillable = [
        "cabor_id",
        "event_id",
        "nama_penginapan",
        "provinsi",
        "kabupaten",
        "alamat_lengkap",
        "lokasi_map",
        "keterangan",
    ];

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    Public Function event()
    {
        return $this->belongsTo(Event::class);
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
