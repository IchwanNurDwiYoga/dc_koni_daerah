<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\AtletListJadwalResource;
use App\Http\Resources\JadwalPertandinganResource;
use App\Models\Atlet;
use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class JadwalPertandinganApiController extends Controller
{
    public function getJadwalPertandingan()
    {
        $data = JadwalPertandingan::getByRoleCabor()
            ->with('cabor', 'nomor', 'venueEvent')->orderBy('tanggal', 'desc')->orderBy('jam_mulai', 'desc')->get();
        return JadwalPertandinganResource::collection($data);
    }

    public function store(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'tanggal' => 'required',
        //     'jam_mulai' => 'required',
        // ]);

        $creator = Auth::user()->name;
        // if ($validator->fails()) return response()->json(['success' => false, 'message' => $validator->errors()->all()]);
        JadwalPertandingan::create([
            'event_id' => $request->event_id,
            'cabor_id' => $request->cabor_id,
            'atlet_id' => json_decode($request->atlet_id),
            'venue_id' => $request->venue_id,
            'nomor_id' => $request->nomor_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'babak' => $request->babak,
            'pertandingan' => $request->pertandingan,
            'keterangan' => $request->keterangan,
            'created_by' => $creator
        ]);

        return response()->json(['success' => true, 'message' => 'Jadwal Pertandingan berhasil ditambah.']);
    }

    public function getJadwalDetail($id)
    {
        $nextMatch = JadwalPertandingan::where('jadwal_id', $id)->with('event:id,nama', 'cabor:id,nama', 'venueEvent')->orderBy('created_at', 'desc')->first();
        if ($nextMatch == null) {
            return response()->json(['data' => null]);
        }
        return new JadwalPertandinganResource($nextMatch);
    }

    public function getJadwalDetailListAtlet($id)
    {
        $jadwal = JadwalPertandingan::where('id', $id)->first();
        $atlet_ids = json_decode($jadwal->atlet_id);
        $namaAtlet = [];
        foreach ($atlet_ids as $atlet_id) {
            $atlet = Atlet::where('id', $atlet_id)->with('profil')->first();
            array_push($namaAtlet, ['nama' => $atlet->profil->nama, 'foto' => $atlet->profil->foto_image]);
        }
        return new AtletListJadwalResource($namaAtlet);
        // foreach($jadwal->)

    }
}
