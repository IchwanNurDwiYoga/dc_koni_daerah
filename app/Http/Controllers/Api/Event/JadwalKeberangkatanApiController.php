<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\JadwalKeberangkatanResource;
use App\Models\JadwalKeberangkatanCabor;
use Illuminate\Http\Request;

class JadwalKeberangkatanApiController extends Controller
{
    Public Function getJadwalKeberangkatan()
    {
        $data = JadwalKeberangkatanCabor::getByRoleCabor()->with('cabor')->where('event_id', 62)->get();

        return JadwalKeberangkatanResource::collection($data);
    }
}
