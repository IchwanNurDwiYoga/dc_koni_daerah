<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Atlet extends Model
{
    use HasFactory;

    protected $table = 'atlet';

    protected $fillable = [
        'profil_id',
        'cabor_id',
        'kondisi_kesehatan',
    ];

    public function cabor(): BelongsTo
    {
        return $this->belongsTo(Cabor::class);
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class);
    }

    public function profil(): BelongsTo
    {
        return $this->belongsTo(Profil::class);
    }

    public function diklat()
    {
        return $this->hasMany(Diklat::class);
    }

    public function pembinaan()
    {
        return $this->hasMany(Pembinaan::class);
    }
}
