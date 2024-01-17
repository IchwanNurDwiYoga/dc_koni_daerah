<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelatih extends Model
{
    use HasFactory;

    protected $table = 'pelatih';

    protected $fillable = [
        'profil_id',
        'cabor_id',
        'email'
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function profil()
    {
        return $this->belongsTo(Profil::class);
    }
    public function diklat(): HasMany
    {
        return $this->hasMany(Diklat::class, 'peserta_id');
    }
}
