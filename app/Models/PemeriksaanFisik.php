<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PemeriksaanFisik extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'pemeriksaan_fisik';
    protected $fillable = ['nama_pemeriksaan', 'file_pemeriksaan', 'atlet_id', 'cabor_id', 'agenda_id', 'level_fisik'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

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

    public static function getByRoleCabor()
    {
        $peserta = self::query();

        $caborId = Cabor::getIdByRole();

        if ($caborId > 0) {
            /*
             * Get Cabor ID
             * and filter it
             */
            $peserta = $peserta
                ->where('pemeriksaan_fisik.cabor_id', $caborId);
        } else if ($caborId === 0) {
            /*
             * return empty data
             */
            $peserta = $peserta->limit(0);
        }
        return $peserta;
    }
}
