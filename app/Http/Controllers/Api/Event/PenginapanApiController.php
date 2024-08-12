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
        $data = Penginapan::getByRoleCabor()->with('cabor')->get();
        return new PenginapanResource($data);
    }
}
