<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HasilPertandinganResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'cabor'=>$this->cabor->nama,
            'nomor'=>$this->nomor->nomor,
            'babak'=>$this->babak,
            'peringkat'=>$this->peringkat,
            'medali'=>$this->medali,
            'laga'=>$this->laga,
            'satuan'=>$this->satuan,
            'hasil'=>$this->hasil,
            'tanggal'=>$this->jadwal?->tanggal,
            'created_at'=>$this->created_at->toDateTimeString()
        ];
    }
}
