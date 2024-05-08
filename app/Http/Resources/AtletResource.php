<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AtletResource extends JsonResource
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
            'atlet_id'=>$this->id,
            'nama'=>$this->profil->nama,
            'jk'=>$this->profil->jenis_kelamin,
            'foto'=>$this->profil->foto,
            'cabor'=>$this->cabor->nama,
            'alamat'=>$this->profil->alamat
        ];
    }
}
