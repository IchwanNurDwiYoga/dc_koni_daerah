<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satlak extends Model
{
    use HasFactory;

    protected $table = 'satlak';
    protected $fillable = [
        'pengurus_id',
        'posisi'
    ];

    Public Function pengurus()
    {
        return $this->belongsTo(PengurusKoni::class);
    }
}
