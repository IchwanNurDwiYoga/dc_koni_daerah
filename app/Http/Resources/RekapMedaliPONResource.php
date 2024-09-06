<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RekapMedaliPONResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "cabor_id"=>$this->id,
            "cabor"=>$this->nama,
            "emas"=>$this->emas,
            "perak"=>$this->perak,
            "perunggu"=>$this->perunggu
        ];
        return parent::toArray($request);
    }
}
