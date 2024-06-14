<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Wasit extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'wasit';

    protected $fillable = [
        'profil_id',
        'cabor_id'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    public function cabor(): BelongsTo
    {
        return $this->belongsTo(Cabor::class);
    }

    public function profil(): BelongsTo
    {
        return $this->belongsTo(Profil::class);
    }

     public function diklat(): HasMany
     {
         return $this->hasMany(Diklat::class, 'peserta_id');
     }

    public static function getByRoleCabor()
    {
        $wasit = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $wasit = $wasit
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $wasit = $wasit->limit(0);
        }
        return $wasit;
    }
}
