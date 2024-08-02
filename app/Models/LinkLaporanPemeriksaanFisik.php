<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinkLaporanPemeriksaanFisik extends Model
{
    use HasFactory;
    protected $table = 'link_laporan_pemeriksaan_fisik';
    protected $primaryKey = 'llpf_id';
    protected $fillable = [
        'agenda_pf_id',
        'cabor_id',
        'atlets_id',
        'nomor_pertandingan_id',
        'gender_atlet_cabor',
        'link_laporan'
    ];

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    Public Function agendaPemeriksaanFisik()
    {
        return $this->belongsTo(AgendaPemeriksaanFisik::class, 'agenda_pf_id');
    }

    Public Function nomorPertandingan()
    {
        return $this->belongsTo(NomorPertandingan::class, 'nomor_pertandingan_id');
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
