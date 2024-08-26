<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PICEvent extends Model
{
    use HasFactory;

    protected $fillable =[
        'event_id',
        'kategori_pic',
        'bidang',
        'nama',
        'nomor'
    ];

    Public Function event()
    {
        return $this->belongsTo(Event::class);
    }
}
