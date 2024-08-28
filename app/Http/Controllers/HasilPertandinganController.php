<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\HasilPertandingan;
use Illuminate\Http\Request;

class HasilPertandinganController extends Controller
{
    public function store(Request $request)
    {
        // return response()->json($request);
        $atlet_id = json_decode($request->atlet_id);
        $nama_atlet = [];
        foreach ($atlet_id as $id) {
            $atlet = Atlet::where('id', $id)->with('profil')->first();
            array_push($nama_atlet, $atlet->profil->nama);
        }

        // return response()->json($nama_atlet);

        HasilPertandingan::create([
            'jadwal_id' => $request->jadwal_id,
            'venue_id' => $request->venue_id,
            'cabor_id' => $request->cabor_id,
            'atlet_id' => $request->atlet_id,
            'event_id' => $request->event_id,
            'nomor_id' => $request->nomor_id,
            'atlet' => json_encode($nama_atlet),
            'babak' => $request->babak,
            'laga' => $request->laga,
            'medali' => $request->medali,
            'peringkat' => $request->peringkat,
            'satuan' => $request->satuan,
            'hasil' => $request->hasil,
            'menang_kalah' => $request->menang_kalah,
            'keterangan' => $request->keterangan
        ]);

        return redirect('/jadwal-pertandingan')->with('success', 'Hasil pertandingan berhasil ditambah');
    }

    Public Function show($id)
    {
        $data = HasilPertandingan::where('jadwal_id', $id)->with('cabor:id,nama', 'jadwal:id,tanggal', 'event:id,nama','nomor:id,nomor', 'venue:id,nama_venue,provinsi')->orderBy('created_at', 'desc')->first();
        return response()->json($data);
    }

}
