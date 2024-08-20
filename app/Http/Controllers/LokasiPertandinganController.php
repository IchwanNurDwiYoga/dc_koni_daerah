<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Event;
use App\Models\LokasiPertandingan;
use App\Models\NomorPertandingan;
use App\Models\Venue;
use App\Models\VenueEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class LokasiPertandinganController extends Controller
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
            'cabor_id'=>'required',
            'event_id'=>'required',
            'venue_id'=>'required',
            'nomor_pertandingan' => 'required'
        ]);

        if($validator->fails()) return to_route('lokasiPertandingan')->with('error', $validator->errors()->all());

        if(strtolower($request->nomor_pertandingan) === 'tidak ada'){
            $nomor = NomorPertandingan::create([
                'event_id'=>$request->event_id,
                'cabor_id'=>$request->cabor_id,
                'nomor'=>$request->nomor_pertandingan_baru,
                'gender'=>$request->gender,
            ]);

            LokasiPertandingan::create([
                'cabor_id'=>$request->cabor_id,
                'event_id'=>$request->event_id,
                'venue_id'=>$request->venue_id,
                'nomor_id' => $nomor->id
            ]);
        return to_route('lokasiPertandingan')->with('success','Berhasil menambah lokasi pertandingan.');

        }

        LokasiPertandingan::create([
            'cabor_id'=>$request->cabor_id,
            'event_id'=>$request->event_id,
            'venue_id'=>$request->venue_id,
            'nomor_id' => $request->nomor_pertandingan
        ]);

        return to_route('lokasiPertandingan')->with('success','Berhasil menambah lokasi pertandingan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(LokasiPertandingan $lokasiPertandingan)
    {
        $data = LokasiPertandingan::getByRoleCabor()->with('event', 'cabor:id,nama', 'venue', 'nomor:id,nomor')->get();
        $event = Event::orderBy('nama')->where('id',62)->get();
        $cabor = Cabor::getByRoleCabor()->orderBy('nama')->get();
        $venue = VenueEvent::orderBy('nama_venue')->get();

        return Inertia::render('LokasiPertandingan',[
            'data'=>$data,
            'cabor'=>$cabor,
            'event'=>$event,
            'venue'=>$venue
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LokasiPertandingan $lokasiPertandingan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LokasiPertandingan $lokasiPertandingan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        LokasiPertandingan::where('id', $id)->delete();
        return to_route('lokasiPertandingan')->with('success', 'Berhasil menghapus data lokasi pertandingan');
    }
}
