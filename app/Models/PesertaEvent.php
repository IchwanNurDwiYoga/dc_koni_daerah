<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaEvent extends Model
{
    use HasFactory;
    protected $table = 'peserta_event';
    protected $fillable = ['event_id', 'atlet_id', 'profil_id'];

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }

    Public Function profil()
    {
        return $this->belongsTo(Profil::class);
    }
}
