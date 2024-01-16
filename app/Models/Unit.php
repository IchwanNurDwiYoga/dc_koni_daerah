<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'unit';

    protected $fillable = [
        'nama',
        'keterangan'
    ];

    public function pengurusKoni()
    {
        return $this->hasMany(PengurusKoni::class);
    }
}
