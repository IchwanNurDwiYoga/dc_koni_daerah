<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Sarpras;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class SarprasController extends Controller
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
            'nama' => 'required',
            'cabor_id' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('facility')->with('error', $validator->errors()->first());
        }

        Sarpras::create([
            'nama' => $request->nama,
            'tahun_pengadaan' => $request->tahun_pengadaan,
            'jumlah' => $request->jumlah,
            'kondisi_baik' => $request->kondisi_baik,
            'kondisi_rusak' => $request->kondisi_rusak,
            'butuh_perbaikan' => $request->butuh_perbaikan,
            'jenis_aset' => $request->jenis_aset,
            'sumber_dana' => $request->sumber_dana,
            'cabor_id' => $request->cabor_id,
        ]);

        return to_route('facility')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sarpras $sarpras)
    {
        $sarpras = Sarpras::getByRoleCabor()
            ->orderBy('created_at', 'desc')
            ->with('cabor')
            ->get();

        $cabor = Cabor::getByRoleCabor()
            ->orderBy('nama')
            ->get();

        return Inertia::render('Facility', [
            'data' => $sarpras,
            'cabor' => $cabor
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
        $sarpras = Sarpras::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.cabor_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('facility')->with('error', $validator->errors()->first());
        }

        $sarpras->update([
            'nama' => $request->data['nama'],
            'tahun_pengadaan' => $request->data['tahun_pengadaan'],
            'jumlah' => $request->data['jumlah'],
            'kondisi_baik' => $request->data['kondisi_baik'],
            'kondisi_rusak' => $request->data['kondisi_rusak'],
            'butuh_perbaikan' => $request->data['butuh_perbaikan'],
            'sumber_dana' => $request->data['sumber_dana'],
            'jenis_aset' => $request->data['jenis_aset'],
            'cabor_id' => $request->data['cabor_id'],
        ]);

        return to_route('facility')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Sarpras::destroy($id);

        return to_route('facility')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Sarpras::whereIn('id', $ids)->delete();

        return to_route('facility')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('sarana_prasarana')->delete();

        return to_route('facility')->with('success', 'Data berhasil dikosongkan');
    }
}
