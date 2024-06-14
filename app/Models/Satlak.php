<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Satlak extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'satlak';
    protected $fillable = [
        'pengurus_id',
        'posisi'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    Public Function pengurus()
    {
        return $this->belongsTo(PengurusKoni::class);
    }
}
