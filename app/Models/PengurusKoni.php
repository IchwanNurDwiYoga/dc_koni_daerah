<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengurusKoni extends Model
{
    use HasFactory;

    protected $table = 'pengurus_koni';

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'alamat',
        'nomor_hp',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'foto_ktp',
        'nik',
        'pendidikan',
        'jabatan'
    ];
}
