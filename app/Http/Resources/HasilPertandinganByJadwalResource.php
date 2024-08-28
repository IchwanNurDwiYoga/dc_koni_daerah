<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HasilPertandinganByJadwalResource extends JsonResource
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
            'tanggal'=>$this->jadwal?->tanggal,
            'cabor'=>$this->cabor->nama,
            'atlet'=>json_decode($this->atlet),
            'nomor'=>$this->nomor->nomor,
            'babak'=>$this->babak,
            'venue'=>$this->venue->nama_venue,
            'provinsi'=>$this->venue->provinsi,
            'laga'=>$this->laga,
            'peringkat'=>$this->peringkat,
            'satuan'=>$this->satuan,
            'hasil'=>$this->hasil,
            'medali'=>$this->medali,
            'created_at'=>$this->created_at->toDateTimeString()
        ];
    }
}
