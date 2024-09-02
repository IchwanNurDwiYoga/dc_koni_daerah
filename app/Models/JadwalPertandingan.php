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
            'jadwal_id',
            'event_id',
            'cabor_id',
            'atlet_id',
            'venue_id',
            'nomor_id',
            'tanggal',
            'jam_mulai',
            'jam_selesai',
            'babak',
            'pertandingan',
            'keterangan',
            'created_by',
            'updated_by',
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


    public static function getByRoleCabor()
    {
        $jadwalPertandingan = self::query();

        $caborId = Cabor::getIdByRole();

        if ($caborId > 0) {
            /*
             * Get Cabor ID
             * and filter it
             */
            $jadwalPertandingan = $jadwalPertandingan
                ->where('cabor_id', $caborId);
        } else if ($caborId === 0) {
            /*
             * return empty data
             */
            $jadwalPertandingan = $jadwalPertandingan->limit(0);
        }
        return $jadwalPertandingan;
    }
}
