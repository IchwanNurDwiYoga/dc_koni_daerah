<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';

    protected $fillable = [
        'nama',
        'jenis',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'foto',
    ];

    protected $appends = [
        'foto_image',
    ];

    protected function fotoImage() : Attribute{
        return new Attribute(
            get : function(){
                if (empty($this->foto)) {
                    return asset('assets/img/koni.png');
                }
                if(Storage::exists('public/'. $this->foto)){
                    return Storage::url($this->foto);
                }
                return asset('assets/img/koni.png');
            }
        );
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function nomor_pertandingan()
    {
        return $this->hasMany(NomorPertandingan::class);
    }

    public function jenis_event(){
        return $this->belongsTo(JenisEvent::class);
    }

    Public Function peserta()
    {
        return $this->hasMany(PesertaEvent::class);
    }

    Public Function cabor_peserta_event()
    {
        return $this->hasMany(CaborPeserta::class);
    }

    Public Function venueEvent()
    {
        return $this->hasMany(VenueEvent::class);
    }

    Public Function hasilPertandingan()
    {
        return $this->hasMany(HasilPertandingan::class);
    }

    Public Function JadwalKeberangkatanCabor()
    {
        return $this->hasMany(JadwalKeberangkatanCabor::class);
    }

    Public Function penginapan()
    {
        return $this->hasMany(Penginapan::class);
    }

    Public Function lokasiPertandingan()
    {
        return $this->hasMany(LokasiPertandingan::class);
    }

    Public Function pic()
    {
        return $this->hasMany(PICEvent::class);
    }
}
