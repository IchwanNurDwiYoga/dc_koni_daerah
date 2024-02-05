<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisEvent extends Model
{
    use HasFactory;

    protected $table = 'jenis_event';
    
    protected $fillable = ['nama'];

    public function event(){
        return $this->hasMany(Event::class);
    }
}
