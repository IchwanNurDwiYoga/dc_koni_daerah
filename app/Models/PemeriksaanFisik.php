<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeriksaanFisik extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan_fisik';
    protected $fillable = ['nama_pemeriksaan', 'file_pemeriksaan', 'atlet_id', 'cabor_id', 'agenda_id', 'level_fisik'];

    public function atlet(){
        return $this->belongsTo(Atlet::class);
    }
    public function cabor(){
        return $this->belongsTo(Cabor::class);
    }
    public function profil(){
        return $this->belongsTo(Profil::class);
    }

    Public Function agendaPemeriksaanFisik()
    {
        return $this->belongsTo(AgendaPemeriksaanFisik::class, 'agenda_id');
    }
}
