<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeMedisRawatJalan extends Model
{
    use HasFactory;
    protected $connection = 'mysql2';
    protected $table = 'medis_resume_medis_rj';
}
