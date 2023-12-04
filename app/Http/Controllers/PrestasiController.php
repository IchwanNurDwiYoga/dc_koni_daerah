<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PrestasiController extends Controller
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
        $validator = Validator::make($request->all(), [
            'emas' => 'required',
            'perak' => 'required',
            'perunggu' => 'required',
            'atlet_id' => 'required',
            'event_id' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        Prestasi::create([
            'emas' => $request->emas,
            'perak' => $request->perak,
            'perunggu' => $request->perunggu,
            'atlet_id' => $request->atlet_id,
            'event_id' => $request->event_id,
        ]);

        return back()->with('success', 'Prestasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestasi $prestasi)
    {
        $prestasi = Prestasi::orderBy('created_at', 'desc')->with('cabor', 'event', 'nomor_pertandingan')->get();
        return Inertia::render('Achievement', [
            'data' => $prestasi
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestasi $prestasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $prestasi = Prestasi::find($id);

        $validator = Validator::make($request->all(), [
            'data.emas' => 'required ',
            'data.perak' => 'required',
            'data.perunggu' => 'required',
            'data.atlet_id' => 'required',
            'data.event_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        $prestasi->update([
            'emas' => $request->data['emas'],
            'perak' => $request->data['perak'],
            'perunggu' => $request->data['perunggu'],
            'atlet_id' => $request->data['atlet_id'],
            'event_id' => $request->data['event_id'],
        ]);

        return back()->with('success', 'Prestasi berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Prestasi::destroy($id);

        return back()->with('success', 'Prestasi berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Prestasi::whereIn('id', $ids)->delete();

        return response()->json(['success' => "Prestasi berhasil dihapus"]);
    }

    public function destroyAll()
    {
        DB::table('prestasi')->delete();

        return back()->with('success', 'Semua prestasi berhasil dihapus');
    }
}
