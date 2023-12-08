<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Event;
use App\Models\FasePertandingan;
use App\Models\NomorPertandingan;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class FasePertandinganController extends Controller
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
            'fase' => 'required',
        ]);

        $validator = Validator::make($request->all(), [
        ]);

        if ($validator->fails()) {
            return to_route('phase')->with('error', $validator->errors()->first());
        }

        try {
            FasePertandingan::create([
                'fase' => $request->fase,
            ]);
        } catch (\Throwable $th) {
            return to_route('phase')->with('error', 'Ada kesalahan saat menambahkan fase pertandingan');
        }

        return to_route('phase')->with('success', 'Fase pertandingan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $data = FasePertandingan::orderBy('created_at', 'desc')->get();

        return Inertia::render('Phase', [
            'data' => $data,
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
        $nomorPertandingan = FasePertandingan::find($id);

        $validator = Validator::make($request->all(), [
            'data.fase' => 'required ',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('phase')->with('error', $validator->errors()->first());
        }

        $nomorPertandingan->update([
            'fase' => $request->data['fase'],
        ]);

        return to_route('phase')->with('success', 'Nomor pertandingan berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            FasePertandingan::destroy($id);
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('phase')->with('error', 'Fase pertandingan tidak dapat dihapus karena sedang digunakan');
            }else{
                return to_route('phase')->with('error', 'Ada kesalahan saat menghapus fase pertandingan');
            }
        }

        return to_route('phase')->with('success', 'Fase pertandingan berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            try {
                FasePertandingan::destroy($id);
            } catch (\Throwable $th) {
                if ($th->getCode() == 23000) {
                    return to_route('phase')->with('error', 'Fase pertandingan tidak dapat dihapus karena sedang digunakan');
                }else{
                    return to_route('phase')->with('error', 'Ada kesalahan saat menghapus fase pertandingan');
                }
            }
        }

        return to_route('phase')->with('success', 'Nomor pertandingan berhasil dihapus');
    }

    public function destroyAll()
    {
        try {
            DB::table('fase_pertandingan')->delete();
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('phase')->with('error', 'Fase pertandingan tidak dapat dihapus karena sedang digunakan');
            }else{
                return to_route('phase')->with('error', 'Ada kesalahan saat menghapus fase pertandingan');
            }
        }

        return to_route('phase')->with('success', 'Fase pertandingan berhasil dihapus');
    }
}



