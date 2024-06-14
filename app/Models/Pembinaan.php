<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pembinaan extends Model
{
    use LogsActivity;

    protected $table = 'pembinaan';

    protected $fillable = [
        'atlet_id',
        'cabor_id',
        'tahun',
        'nominal',
    ];

    protected $appends = [
        'nominal_rupiah'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    protected function nominalRupiah(): Attribute{
        return new Attribute(
            get: function (){
                $indonesia = number_format($this->nominal, 0, ',', '.');
                return 'Rp '.$indonesia;
            }
        );
    }

    public static function getByRoleCabor()
    {
        $pembinaan = self::query();

        $caborId = Cabor::getIdByRole();

        if($caborId > 0){
            /*
             * Get Cabor ID
             * and filter it
             */
            $pembinaan = $pembinaan
                ->where('cabor_id', $caborId);
        }else if($caborId === 0){
            /*
             * return empty data
             */
            $pembinaan = $pembinaan->limit(0);
        }
        return $pembinaan;
    }

    public function atlet(): BelongsTo
    {
        return $this->belongsTo(Atlet::class);
    }

    Public Function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }
}
