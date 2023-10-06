<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    use HasFactory;

    protected $table = 'prestasi';

    protected $fillable = [
        'emas',
        'perak',
        'perunggu',
        'atlet_id',
        'event_id'
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
