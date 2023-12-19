<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembinaan extends Model
{
    protected $table = 'pembinaan';

    protected $fillable = [
        'atlet_id',
        'tahun',
        'nominal',
    ];

    protected $appends = [
        'nominal_rupiah'
    ];

    protected function nominalRupiah(): Attribute{
        return Attribute::make(
            get: function (string $value){
                $indonesia = number_format($value, 0, ',', '.');
                return 'Rp '.$indonesia;
            }
        );
    }

    public function atlet(): BelongsTo
    {
        return $this->belongsTo(Atlet::class);
    }
}
