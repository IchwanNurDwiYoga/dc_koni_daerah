<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\LokasiPertandinganResource;
use App\Models\LokasiPertandingan;
use Illuminate\Http\Request;

class LokasiPertandinganApiController extends Controller
{
    Public Function getLokasiPertandingan()
    {
        $data = LokasiPertandingan::getByRoleCabor()->with('cabor:id,nama','nomor', 'venue')->where('event_id', 62)->get();
        return LokasiPertandinganResource::collection($data);
    }
}
