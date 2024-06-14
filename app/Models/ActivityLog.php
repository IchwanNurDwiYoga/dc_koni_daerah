<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table='activity_log';

    Public Function user()
    {
        return $this->belongsTo(User::class, 'causer_id', 'id');
    }
}
