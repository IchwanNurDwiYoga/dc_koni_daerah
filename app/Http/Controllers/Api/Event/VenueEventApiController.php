<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\VenueEventResource;
use App\Models\VenueEvent;
use Illuminate\Http\Request;

class VenueEventApiController extends Controller
{
    Public Function getVenueEvent()
    {
        $data = VenueEvent::where('event_id', 62)->orderBy('provinsi')->with('event')->get();

        return VenueEventResource::collection($data);
    }
}
