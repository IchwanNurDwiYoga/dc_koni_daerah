<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Diklat;
use App\Models\Sarpras;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class DiklatController extends Controller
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
            'kegiatan' => 'required',
            'atlet_id' => 'required',
            'tanggal' => 'required',
            'lokasi' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('training')->with('error', $validator->errors()->first());
        }

        Diklat::create([
            'kegiatan' => $request->kegiatan,
            'atlet_id' => $request->atlet_id,
            'tanggal' => $request->tanggal,
            'durasi' => $request->durasi,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'satuan_durasi' => $request->satuan_durasi,
        ]);

        return to_route('training')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Diklat $diklat)
    {
        $diklat = Diklat::orderBy('created_at', 'desc')->with('atlet.profil')->get();
        $atlet = Atlet::with('profil')->get();
        return Inertia::render('TrainingCamp', [
            'data' => $diklat,
            'atlet' => $atlet
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sarpras $sarpras)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $diklat = Diklat::find($id);

        $validator = Validator::make($request->all(), [
            'data.kegiatan' => 'required',
            'data.atlet_id' => 'required',
            'data.tanggal' => 'required',
            'data.lokasi' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('training')->with('error', $validator->errors()->first());
        }

        $diklat->update([
            'kegiatan' => $request->data['kegiatan'],
            'atlet_id' => $request->data['atlet_id'],
            'tanggal' => $request->data['tanggal'],
            'durasi' => $request->data['durasi'],
            'lokasi' => $request->data['lokasi'],
            'keterangan' => $request->data['keterangan'],
            'satuan_durasi' => $request->data['satuan_durasi'],
        ]);

        return to_route('training')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Diklat::destroy($id);

        return to_route('training')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Diklat::whereIn('id', $ids)->delete();

        return to_route('training')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('diklat')->delete();

        return to_route('training')->with('success', 'Data berhasil dikosongkan');
    }
}


