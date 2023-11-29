<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NomorPertandingan extends Model
{
    protected $table = 'nomor_pertandingan';

    const GENDER = [
        'PUTRA',
        'PUTRI',
        'TERBUKA'
    ];

    public static function getGender(): array
    {
        return self::GENDER;
    }
}
