<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengurusProvinsiCabor extends Model
{
    use HasFactory;

    protected $table = 'pengurus_provinsi_cabor';

    protected $fillable = [
        'cabor_id',
        'profil_id',
        'masa_bakti',
        'jabatan'
    ];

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
