<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JenisEvent extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'jenis_event';
    
    protected $fillable = ['nama'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    public function event(){
        return $this->hasMany(Event::class);
    }
}
