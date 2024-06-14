<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class FasePertandingan extends Model
{

    use LogsActivity;

    protected $table = 'fase_pertandingan';

    protected $fillable = [
        'fase',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }
}
