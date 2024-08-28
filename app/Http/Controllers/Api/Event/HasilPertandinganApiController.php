<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\HasilPertandinganByJadwalResource;
use App\Http\Resources\HasilPertandinganResource;
use App\Models\Atlet;
use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HasilPertandinganApiController extends Controller
{
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cabor_id' => 'required',
            'event_id' => 'required',
            'nomor_id' => 'required',
            'babak' => 'required',
            'peringkat' => 'required',
            'laga' => 'required',
            'satuan' => 'required',
            'hasil' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => true, 'message' => $validator->errors()->all()]);
        }

        $atlet_id = json_decode($request->atlet_id);
        $nama_atlet = [];
        foreach ($atlet_id as $id) {
            $atlet = Atlet::where('id', $id)->with('profil')->first();
            array_push($nama_atlet, $atlet->profil->nama);
        }

        $hasil = HasilPertandingan::create([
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

        return response()->json(['success' => true, 'message' => 'Hasli pertandingan berhasil disimpan.', 'data' => $hasil->orderBy('created_at', 'desc')->first()]);
    }

    public function getHasilPertandingan()
    {
        $data = HasilPertandingan::getByRoleCabor()->with('jadwal', 'cabor:id,nama', 'nomor', 'event:id,nama', 'venue:id,nama_venue,provinsi')->orderBy('created_at', 'desc')->get();
        return HasilPertandinganResource::collection($data);
    }

    public function getHasilPertandinganByJadwal($id)
    {
        $data = HasilPertandingan::where('jadwal_id', $id)
            ->with('jadwal', 'cabor:id,nama', 'nomor', 'event:id,nama', 'venue:id,nama_venue,provinsi')
            ->orderBy('created_at', 'desc')->first();

        if ($data == null) {
            return response()->json(['data' => null]);
        }

        return new HasilPertandinganByJadwalResource($data);
    }

    public function getMedali() {}
}
