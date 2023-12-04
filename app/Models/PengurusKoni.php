<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengurusKoni extends Model
{
    use HasFactory;

    protected $table = 'pengurus_koni';

    protected $fillable = [
        'profil_id'
    ];

    public function profil()
    {
        return $this->belongsTo(Profil::class);
    }
}
