<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalKeberangkatanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "cabor_id" => $this->cabor_id,
            "event_id" => $this->event_id,
            "tanggal_berangkat" => $this->tanggal_berangkat,
            "tanggal_pulang" => $this->tanggal_pulang,
            "cabor" => $this->cabor->nama,
            'rute_berangkat'=>$this->rute_berangkat,
            'rute_pulang'=>$this->rute_pulang,
            'rute_transit_berangkat'=>$this->rute_transit_berangkat,
            'rute_transit_pulang'=>$this->rute_transit_pulang,
            'kendaraan_berangkat'=>$this->kendaraan_berangkat,
            'kendaraan_pulang'=>$this->kendaraan_pulang,
            'kendaraan_transit_berangkat'=>$this->kendaraan_transit_berangkat,
            'kendaraan_transit_pulang'=>$this->kendaraan_transit_pulang,
            'keterangan'=>$this->keterangan,
        ];
    }
}
