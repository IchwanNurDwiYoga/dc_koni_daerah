<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Wasit;
use Illuminate\Http\Request;

class WasitApiController extends Controller
{
    Public Function totalWasit()
    {
        $total = Wasit::count();
        return response()->json(['total_wasit'=>$total]);
    }
}
