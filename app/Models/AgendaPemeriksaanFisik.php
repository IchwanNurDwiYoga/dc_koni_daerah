<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgendaPemeriksaanFisik extends Model
{
    use HasFactory;
    protected $table = 'agenda_pemeriksaan_fisik';
    protected $fillable = ['nama_agenda'];

    Public Function pemeriksaanFisik()
    {
        return $this->hasMany(PemeriksaanFisik::class, 'agenda_id', 'id');
    }

    Public Function linkLaporanPemeriksaanFisik()
    {
        return $this->hasMany(LinkLaporanPemeriksaanFisik::class, 'agenda_pf_id', 'id');
    }
}
