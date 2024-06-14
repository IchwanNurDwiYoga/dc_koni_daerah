<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PengurusKoni extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'pengurus_koni';

    protected $fillable = [
        'profil_id',
        'tanggal_mulai',
        'tanggal_akhir',
        'unit_id',
        'jabatan_id',
        'is_aktif'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date:Y-m-d',
        'tanggal_akhir' => 'date:Y-m-d',
        'is_aktif' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logFillable(['*']);
        // Chain fluent methods for configuration options
    }

    public function profil(): BelongsTo
    {
        return $this->belongsTo(Profil::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    /**
     * Get all of the satlak for the PengurusKoni
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function satlak(): HasMany
    {
        return $this->hasMany(Satlak::class);
    }
}
