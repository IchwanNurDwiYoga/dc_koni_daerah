<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NomorPertandinganResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'cabor_id'=>$this->cabor_id,
            'cabor'=>$this->cabor->nama,
            'nomor_id'=>$this->id,
            'nomor'=>$this->nomor,
            'gender'=>$this->gender
        ];
    }
}
