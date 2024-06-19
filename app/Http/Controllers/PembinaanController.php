<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Pembinaan;
use App\Models\Sarpras;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PembinaanController extends Controller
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
    public function storeFundAtlet(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'atlet_id' => 'required',
            'cabor_id' => 'required',
            'tahun' => 'required',
            'nominal' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect('/athlete/detail/'.$request->atlet_id)->with('error', $validator->errors()->first());
        }

        Pembinaan::create([
            'atlet_id' => $request->atlet_id,
            'cabor_id' => $request->cabor_id,
            'tahun' => $request->tahun,
            'nominal' => $request->nominal,
        ]);

        return redirect('/athlete/detail/'.$request->atlet_id)->with('success', 'Data berhasil ditambahkan');
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'atlet_id' => 'required',
            'cabor_id' => 'required',
            'tahun' => 'required',
            'nominal' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('fund')->with('error', $validator->errors()->first());
        }

        Pembinaan::create([
            'atlet_id' => $request->atlet_id,
            'cabor_id' => $request->cabor_id,
            'tahun' => $request->tahun,
            'nominal' => $request->nominal,
        ]);

        return to_route('fund')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sarpras $sarpras)
    {
        $pembinaan = Pembinaan::getByRoleCabor()->orderBy('created_at', 'desc')->with('atlet.profil','cabor')->get();
        $atlet = Atlet::getByRoleCabor()->with('profil')->get();
        $cabor = Cabor::getByRoleCabor()->get();
        return Inertia::render('Funds', [
            'data' => $pembinaan,
            'atlet' => $atlet,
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
        $pembinaan = Pembinaan::find($id);

        $validator = Validator::make($request->all(), [
            'data.atlet_id' => 'required',
            'data.cabor_id' => 'required',
            'data.tahun' => 'required',
            'data.nominal' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('fund')->with('error', $validator->errors()->first());
        }

        $pembinaan->update([
            'atlet_id' => $request->data['atlet_id'],
            'cabor_id' => $request->data['cabor_id'],
            'tahun' => $request->data['tahun'],
            'nominal' => $request->data['nominal'],
        ]);

        return to_route('fund')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Pembinaan::destroy($id);

        return to_route('fund')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Pembinaan::whereIn('id', $ids)->delete();

        return to_route('fund')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('pembinaan')->delete();

        return to_route('fund')->with('success', 'Data berhasil dikosongkan');
    }
}

