<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Venue extends Model
{
    use HasFactory;

    protected $table = 'venue';

    protected $fillable = [
        'nama',
        'sejarah',
        'kapasitas',
        'kondisi',
        'email',
        'nomor_hp',
        'alamat',
        'lokasi',
        'foto',
    ];

    protected $appends = ['foto_image'];

    protected function fotoImage() : Attribute{
        return new Attribute(
            get : function(){
                if (empty($this->foto)) {
                    return asset('assets/img/koni.png');
                }
                if(Storage::exists('public/'. $this->foto)){
                    return Storage::url($this->foto);
                }
                return asset('assets/img/koni.png');
            }
        );
    }
}
