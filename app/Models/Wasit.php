<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wasit extends Model
{
    use HasFactory;

    protected $table = 'wasit';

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
