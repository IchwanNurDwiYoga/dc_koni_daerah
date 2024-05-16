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
}
