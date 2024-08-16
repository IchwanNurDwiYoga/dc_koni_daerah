<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LokasiPertandinganResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id"=> $this->id,
            "cabor_id"=> $this->cabor_id,
            "event_id"=> $this->event_id,
            "tanggal_berangkat"=> $this->tanggal_berangkat,
            "tanggal_pulang"=> $this->tanggal_pulang,
            "cabor"=> $this->cabor->nama
        ];
    }
}
