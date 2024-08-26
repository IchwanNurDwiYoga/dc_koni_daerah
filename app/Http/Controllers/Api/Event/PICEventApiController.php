<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\PICEventResource;
use App\Models\PICEvent;
use Illuminate\Http\Request;

class PICEventApiController extends Controller
{
    Public Function getPICPBAceh()
    {
        $data = PICEvent::where('kategori_pic', 'PB PON Aceh')->get();

        return PICEventResource::collection($data);
    }

    Public Function getPICPBSumut()
    {
        $data = PICEvent::where('kategori_pic', 'PB PON Sumut')->get();

        return PICEventResource::collection($data);
    }
    
    Public Function getPICOFCAceh()
    {
        $data = PICEvent::where('kategori_pic', 'Official Aceh')->get();

        return PICEventResource::collection($data);
    }
    
    Public Function getPICOFCSumut()
    {
        $data = PICEvent::where('kategori_pic', 'Official Sumut')->get();

        return PICEventResource::collection($data);
    }
}
