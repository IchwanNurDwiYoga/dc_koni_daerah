<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonevFisikAtlet extends Model
{
    use HasFactory;
    protected $table = 'monev_fisik_atlet';
    protected $fillable = [
        'cabor_id',
        'atlet_id',
        'profil_id',
        'tinggi',
        'berat',
        'tahun_lahir',
        'usia',
        'hrmax',
        'vo2max_baseline',
        'top_line_vo2max',
        'max_load',
        'max_duration_per_sesion',
        'updated_by'
    ];

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    Public Function profil()
    {
        return $this->belongsTo(Profil::class);
    }
}
