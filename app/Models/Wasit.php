<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wasit extends Model
{
    use HasFactory;

    protected $table = 'wasit';

    protected $fillable = [
        'profil_id',
        'cabor_id'
    ];

    public function cabor(): BelongsTo
    {
        return $this->belongsTo(Cabor::class);
    }

    public function profil(): BelongsTo
    {
        return $this->belongsTo(Profil::class);
    }

     public function diklat(): HasMany
     {
         return $this->hasMany(Diklat::class, 'peserta_id');
     }
}
