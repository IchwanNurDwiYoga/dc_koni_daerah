<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\VenueEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class VenueEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'event_id' => 'required',
            'nama_venue'=>'required',
            'provinsi'=>'required',
            'kabupaten'=>'required',
            'foto'=>'required',
            'foto'=>['mimes:jpg,png,svg,', 'max:1024'],
            // 'foto_file'=>['mimes:jpg,png,svg,', 'max:1024'],
        ]);

        if($validator->fails()){
            return to_route('venueEvent')->with('error', $validator->errors()->all());
        }

        $foto = '';

        $foto1=[];

        if ($request->foto )
        {
            $image = $request->file('fotoFile');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/venue-event');
                $uploadedFile->move($destinationPath, $name);
                $foto = 'venue-event' . '/' . $name;
            }
        } else {
            $foto = null;
        }

        $venue = VenueEvent::create([
            'event_id'=>$request->event_id,
            'nama_venue'=>$request->nama_venue,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'lokasi_map' => $request->lokasi_map,
            'foto' =>$foto
        ]);

        return to_route('venueEvent')->with('success', 'Venue Event ditambah.');
    }

    /**
     * Display the specified resource.
     */
    public function show(VenueEvent $venueEvent)
    {
        $venues = VenueEvent::with('event')->orderBy('nama_venue')->get();
        $events = Event::orderBy('nama')->where('id', 62)->get();
        return Inertia::render('VenueEvent', [
            'data'=>$venues,
            'event'=>$events
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VenueEvent $venueEvent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VenueEvent $venueEvent)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $venue = VenueEvent::where('id', $id)->first();
        $file_exist = File::exists(public_path('storage/'.$venue->foto));
        if($file_exist){
            File::delete(public_path('storage/'.$venue->foto));
            $venue->delete();
            return to_route('venueEvent')->with('success', 'Data berhasil dihapus.');
        }
        return to_route('venueEvent')->with('error', 'Data gagal dihapus.');
    }
    Public Function getVenueEvent($id)
    {   
        $venue = VenueEvent::where('id', $id)->orderBy('nama_venue')->first();
        return response()->json($venue);
    }
}
