<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Event;
use App\Models\NomorPertandingan;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class NomorPertandinganController extends Controller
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
            'cabor_id'=> 'required',
            'event_id' => 'required',
            'nomor' => 'required',
            'gender' => 'required',
        ]);

        $validator = Validator::make($request->all(), [
        ]);

        if ($validator->fails()) {
            return to_route('match')->with('error', $validator->errors()->first());
        }

        try {
            NomorPertandingan::create([
                'event_id' => $request->event_id,
                'cabor_id' => $request->cabor_id,
                'nomor' => $request->nomor,
                'gender' => $request->gender,
                'keterangan' => $request->keterangan
            ]);
        } catch (\Throwable $th) {
            return to_route('match')->with('error', 'Ada kesalahan saat menambahkan nomor pertandingan');
        }

        return to_route('match')->with('success', 'Nomor pertandingan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(NomorPertandingan $nomorPertandingan)
    {
        $event = Event::orderBy('created_at', 'desc')->get();
        $cabor = Cabor::getByRoleCabor()
            ->orderBy('created_at', 'desc')
            ->get();
        $nomorPertandingan = NomorPertandingan::getByRoleCabor()
            ->orderBy('created_at', 'desc')
            ->with('cabor', 'event')
            ->get();

        return Inertia::render('MatchNumber', [
            'data' => $nomorPertandingan,
            'event' => $event,
            'cabor' => $cabor,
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
        $nomorPertandingan = NomorPertandingan::find($id);

        $validator = Validator::make($request->all(), [
            'data.nomor' => 'required ',
            'data.event_id' => 'required',
            'data.cabor_id' => 'required',
            'data.gender' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('match')->with('error', $validator->errors()->first());
        }

        $nomorPertandingan->update([
            'nomor' => $request->data['nomor'],
            'event_id' => $request->data['event_id'],
            'cabor_id' => $request->data['cabor_id'],
            'gender' => $request->data['gender'],
            'keterangan' => $request->data['keterangan'],
        ]);

        return to_route('match')->with('success', 'Nomor pertandingan berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            NomorPertandingan::destroy($id);
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('match')->with('error', 'Nomor pertandingan tidak dapat dihapus karena sedang digunakan');
            }else{
                return to_route('match')->with('error', 'Ada kesalahan saat menghapus nomor pertandingan');
            }
        }

        return to_route('match')->with('success', 'Nomor pertandingan berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            try {
                NomorPertandingan::destroy($id);
            } catch (\Throwable $th) {
                if ($th->getCode() == 23000) {
                    return to_route('match')->with('error', 'Nomor pertandingan tidak dapat dihapus karena sedang digunakan');
                }else{
                    return to_route('match')->with('error', 'Ada kesalahan saat menghapus nomor pertandingan');
                }
            }
        }

        return to_route('match')->with('success', 'Nomor pertandingan berhasil dihapus');
    }

    public function destroyAll()
    {
        try {
            DB::table('nomor_pertandingan')->delete();
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('match')->with('error', 'Nomor pertandingan tidak dapat dihapus karena sedang digunakan');
            }else{
                return to_route('match')->with('error', 'Ada kesalahan saat menghapus nomor pertandingan');
            }
        }

        return to_route('match')->with('success', 'Nomor pertandingan berhasil dihapus');
    }
}


