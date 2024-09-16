<?php

namespace App\Http\Controllers;

use App\Http\Resources\HasilPertandinganResource;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\HasilPertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HasilPertandinganController extends Controller
{
    public function store(Request $request)
    {
        $creator = Auth::user()->name;
        $nama_atlet = [];
        if ($request->atlet_id != 'null') {
            $atlet_id = json_decode($request->atlet_id);
            foreach ($atlet_id as $id) {
                $atlet = Atlet::where('id', $id)->with('profil')->first();
                array_push($nama_atlet, $atlet->profil->nama);
            }
        }

        // return response()->json($nama_atlet);
        $isHasAdded = HasilPertandingan::where('jadwal_id', $request->jadwal_id)->get();
        if (count($isHasAdded) > 0) {
            return to_route('jadwalPertandingan')->with('error', 'Hasil pertandingan telah ditambah sebelumnya.');
        }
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
            'keterangan' => $request->keterangan,
            'created_by' => $creator
        ]);

        return redirect('/jadwal-pertandingan')->with('success', 'Hasil pertandingan berhasil ditambah');
    }

    Public Function showRekap()
    {
        $data = HasilPertandingan::getByRoleCabor()->with('jadwal', 'cabor:id,nama', 'nomor', 'event:id,nama', 'venue:id,nama_venue,provinsi')->get()->sortByDesc('jadwal.tanggal')->sortBy('cabor.nama');
        $hasil = HasilPertandinganResource::collection($data);
        $event = Event::orderBy('tanggal_mulai','desc')->get();
        $cabor = Cabor::getByRoleCabor()->orderBy('nama')->get();

        $totalMedals = [
            'emas' => 0,
            'perak' => 0,
            'perunggu' => 0,
        ];

        $prestasis = HasilPertandingan::where('event_id', 62)->get();
        foreach($prestasis as $prestasi){
            switch (strtoupper($prestasi->medali)) {
                case 'EMAS':
                    $totalMedals['emas']++;
                    break;
                case 'PERAK':
                    $totalMedals['perak']++;
                    break;
                case 'PERUNGGU':
                    $totalMedals['perunggu']++;
                    break;
            }
        }


        return Inertia::render('HasilPertandingan', [
            'data' => $hasil,
            'cabor' => $cabor,
            'totalMedali' => $totalMedals,
            'event' => $event
        ]);
        
    }

    public function show($id)
    {
        $data = HasilPertandingan::where('jadwal_id', $id)->with('cabor:id,nama', 'jadwal:id,tanggal', 'event:id,nama', 'nomor:id,nomor,gender', 'venue:id,nama_venue,provinsi')->orderBy('created_at', 'desc')->first();
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $creator = Auth::user()->name;
        HasilPertandingan::where('id', $id)->update([
            'peringkat' => $request->peringkat,
            'medali' => $request->medali,
            'satuan' => $request->satuan,
            'hasil' => $request->hasil,
            'keterangan' => $request->keterangan,
            'updated_by' => $creator
        ]);

        return to_route('jadwalPertandingan')->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        HasilPertandingan::destroy($id);
        return to_route('jadwalPertandingan')->with('success', 'Data berhasil dihapus.');
    }
}
