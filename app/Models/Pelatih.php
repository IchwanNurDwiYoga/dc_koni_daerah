<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelatih extends Model
{
    use HasFactory;

    protected $table = 'pelatih';

    protected $fillable = [
        'nama',
        'nik',
        'email',
        'nomor_hp',
        'alamat',
        'foto',
        'cabor_id'
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

}
