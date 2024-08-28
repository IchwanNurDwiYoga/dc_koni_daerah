<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalPertandinganResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            "id" => $this->id,
            "jadwal_id" => $this->jadwal_id,
            "event_id" => $this->event_id,
            "cabor_id" => $this->cabor_id,
            "atlet_id" => $this->atlet_id,
            "venue_id" => $this->venue_id,
            "nomor_id" => $this->nomor_id,
            "pertandingan" => $this->pertandingan,
            "babak" => $this->babak,
            "provinsi" => $this->venueEvent->provinsi,
            "tanggal" => $this->tanggal,
            "jam_mulai" => $this->jam_mulai,
            "jam_selesai" => $this->jam_selesai,
            "keterangan" => $this->keterangan,
            "cabor" => $this->cabor->nama,
            "nomor" => $this->nomor->nomor,
            "nama_venue" => $this->venueEvent->nama_venue,
            "lokasi_map" => $this->venueEvent->lokasi_map,
        ];
    }
}
