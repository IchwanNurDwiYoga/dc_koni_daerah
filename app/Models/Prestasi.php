<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    use HasFactory;

    protected $table = 'prestasi';

    protected $fillable = [
        'atlet_id',
        'cabor_id',
        'event_id',
        'nomor_pertandingan_id',
        'medali',
        'fase_id'
    ];

    protected $casts = [
        'atlet_id' => 'array'
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function nomor_pertandingan()
    {
        return $this->belongsTo(NomorPertandingan::class);
    }

    public function fase_pertandingan()
    {
        return $this->belongsTo(FasePertandingan::class);
    }
}
