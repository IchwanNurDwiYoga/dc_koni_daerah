<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPertandingan extends Model
{
    use HasFactory;
    protected $table = 'jadwal_pertandingan';
    protected $fillable = [
            'event_id',
            'cabor_id',
            'venue_id',
            'nomor_id',
            'provinsi',
            'kabupaten',
            'alamat_lengkap_pertandingan',
            'tanggal',
            'jam_mulai',
            'jam_selesai',
            'keterangan',
    ];

    /**
     * Get the cabor that owns the JadwalPertandingan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cabor(): BelongsTo
    {
        return $this->belongsTo(Cabor::class);
    }

    /**
     * Get the event that owns the JadwalPertandingan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the lokasi that owns the JadwalPertandingan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function lokasiPertandingan(): BelongsTo
    {
        return $this->belongsTo(LokasiPertandingan::class);
    }

    Public Function venueEvent()
    {
        return $this->belongsTo(VenueEvent::class,'venue_id', 'id');
    }

    Public Function nomor()
    {
        return $this->belongsTo(NomorPertandingan::class);
    }

    Public Function HasilPertandingan()
    {
        return $this->hasMany(HasilPertandingan::class);
    }
}
