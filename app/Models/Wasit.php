<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wasit extends Model
{
    use HasFactory;

    protected $table = 'wasit';

    protected $fillable = [
        'email',
        'profil_id',
        'cabor_id'
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function profil()
    {
        return $this->belongsTo(Profil::class);
    }
    // public function diklat()
    // {
    //     return $this->hasMany(Diklat::class);
    // }
}
