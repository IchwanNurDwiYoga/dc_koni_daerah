<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Event;
use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PenginapanController extends Controller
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
            'nama_penginapan'=>'required',
            'provinsi'=>'required',
            'kabupaten'=>'required',
            'alamat_lengkap'=>'required',
            'lokasi_map'=>'required',
        ]);

        if($validator->fails()) return to_route('penginapan')->with('error', $validator->errors()->all());

        Penginapan::create([
            'cabor_id'=>$request->cabor_id,
            'event_id'=>$request->event_id,
            'nama_penginapan'=>$request->nama_penginapan,
            'alamat_lengkap'=>$request->alamat_lengkap,
            'provinsi'=>$request->provinsi,
            'kabupaten'=>$request->kabupaten,
            'lokasi_map'=>$request->lokasi_map,
            'keterangan'=>$request->keterangan,
        ]);

        return to_route('penginapan')->with('success', 'Berhasil menambahkan data penginapan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $data = Penginapan::getByRoleCabor()->with('cabor', 'event')->get();
        $cabor = Cabor::orderBy('nama')->get();
        $event = Event::orderBy('nama')->where('id', 62)->get();
        return Inertia::render('Penginapan',[
            'data'=>$data,
            'cabor'=>$cabor,
            'event'=>$event
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penginapan $penginapan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Penginapan::where('id', $id)->delete();
        return to_route('penginapan')->with('success', 'Data penginapan berhasil dihapus');
    }
}
