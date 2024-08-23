<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\PenginapanResource;
use App\Models\Penginapan;
use Illuminate\Http\Request;

class PenginapanApiController extends Controller
{
    Public Function getPenginapan()
    {
        $data = Penginapan::getByRoleCabor()
        ->join('cabor', 'cabor.id','=', 'penginapan.cabor_id')
        ->select('penginapan.*', 'cabor.nama as nama_cabor')
        ->orderBy('nama_penginapan')
        ->get();
        return new PenginapanResource($data);
    }
}
