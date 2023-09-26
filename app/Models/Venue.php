<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use HasFactory;

    protected $table = 'venue';

    protected $fillable = [
        'nama',
        'sejarah',
        'kapasitas',
        'kondisi',
        'email',
        'nomor_hp',
        'alamat',
        'lokasi',
        'foto',
    ];
}
