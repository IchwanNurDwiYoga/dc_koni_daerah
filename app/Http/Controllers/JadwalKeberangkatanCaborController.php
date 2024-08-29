<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Event;
use App\Models\JadwalKeberangkatanCabor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class JadwalKeberangkatanCaborController extends Controller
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
    public function create(Request $request) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return response()->json($request);
        $validator = Validator::make($request->all(), [
            'cabor_id' => 'required',
            'event_id' => 'required',
            'tanggal_berangkat' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('jadwalKeberangkatan')->with('error', $validator->errors()->all());
        }

        JadwalKeberangkatanCabor::create([
            'cabor_id' => $request->cabor_id,
            'event_id' => $request->event_id,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_pulang' => $request->tanggal_pulang,
            'rute_berangkat' => $request->rute_berangkat,
            'rute_pulang' => $request->rute_pulang,
            'rute_transit_berangkat' => $request->rute_transit_berangkat,
            'rute_transit_pulang' => $request->rute_transit_pulang,
            'kendaraan_berangkat' => $request->kendaraan_berangkat,
            'kendaraan_pulang' => $request->kendaraan_pulang,
            'kendaraan_transit_berangkat' => $request->kendaraan_transit_berangkat,
            'kendaraan_transit_pulang' => $request->kendaraan_transit_pulang,
            'keterangan' => $request->keterangan,
        ]);

        return to_route('jadwalKeberangkatan')->with('success', 'Berhasil menambahkan jadwal keberangkaatn dan kepulangan cabor.');
    }

    /**
     * Display the specified resource.
     */
    public function show(JadwalKeberangkatanCabor $jadwalKeberangkatanCabor)
    {
        $data = JadwalKeberangkatanCabor::getByRoleCabor()->with('cabor', 'event')->orderBy('created_at', 'desc')->get();
        $cabor = Cabor::orderBy('nama')->get();
        $event = Event::orderBy('nama')->where('id', 62)->get();

        return Inertia::render('JadwalKeberangkatan', [
            'data' => $data,
            'cabor' => $cabor,
            'event' => $event
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JadwalKeberangkatanCabor $jadwalKeberangkatanCabor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = JadwalKeberangkatanCabor::where('id', $id)->first();
        $data->update([
            'event_id'=>$request->event_id,
            'cabor_id'=>$request->cabor_id,
            'tanggal_berangkat'=>$request->tanggal_berangkat,
            'rute_berangkat'=>$request->rute_berangkat,
            'kendaraan_berangkat'=>$request->kendaraan_berangkat,
            'rute_transit_berangkat'=>$request->rute_transit_berangkat,
            'kendaraan_transit_berangkat'=>$request->kendaraan_transit_berangkat,
            
            'tanggal_pulang'=>$request->tanggal_pulang,
            'rute_pulang'=>$request->rute_pulang,
            'kendaraan_pulang'=>$request->kendaraan_pulang,
            'rute_transit_pulang'=>$request->rute_transit_pulang,
            'kendaraan_transit_pulang'=>$request->kendaraan_transit_pulang,
            'keterangan'=>$request->keterangan,
        ]);

        return to_route('jadwalKeberangkatan')->with('success', 'Data berhasil diuba');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        JadwalKeberangkatanCabor::where('id', $id)->delete();
        return to_route('jadwalKeberangkatan')->with('success', 'Jadwal keberangkatan berhasil dihapus');
    }
}
