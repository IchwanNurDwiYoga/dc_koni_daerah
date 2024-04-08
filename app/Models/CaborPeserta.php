<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaborPeserta extends Model
{
    use HasFactory;

    protected $table = 'cabor_peserta_event';
    protected $fillable = [
        'event_id',
        'cabor_id'
    ];

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }
}
