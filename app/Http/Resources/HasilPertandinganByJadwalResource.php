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
            'cabor'=>$this->cabor->nama,
            'nomor'=>$this->nomor->nomor,
            'babak'=>$this->babak,
            'peringkat'=>$this->peringkat,
            'medali'=>$this->medali,
            'laga'=>$this->laga,
            'satuan'=>$this->satuan,
            'hasil'=>$this->hasil,
            'created_at'=>$this->created_at->toDateTimeString()
        ];
    }
}
