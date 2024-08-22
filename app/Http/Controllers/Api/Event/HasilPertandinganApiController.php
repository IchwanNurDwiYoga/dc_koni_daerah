<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\HasilPertandinganByJadwalResource;
use App\Http\Resources\HasilPertandinganResource;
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

        $hasil = HasilPertandingan::create([
            'jadwal_id' => $request->jadwal_id,
            'cabor_id' => $request->cabor_id,
            'event_id' => $request->event_id,
            'nomor_id' => $request->nomor_id,
            'babak' => $request->babak,
            'peringkat' => $request->peringkat,
            'medali' => $request->medali,
            'laga' => $request->laga,
            'satuan' => $request->satuan,
            'hasil' => $request->hasil,
        ]);

        return response()->json(['success' => true, 'message' => 'Hasli pertandingan berhasil disimpan.', 'data' => $hasil->orderBy('created_at', 'desc')->first()]);
    }

    public function getHasilPertandingan()
    {
        $data = HasilPertandingan::getByRoleCabor()->with('jadwal', 'cabor:id,nama', 'nomor', 'event:id,nama')->orderBy('created_at', 'desc')->paginate(5);
        return HasilPertandinganResource::collection($data);
    }

    public function getHasilPertandinganByJadwal($id)
    {
        $data = HasilPertandingan::where('jadwal_id', $id)
            ->with('nomor:id,nomor', 'cabor:id,nama')
            ->orderBy('created_at', 'desc')->first();

        if ($data == null) {
            return response()->json(['data' => null]);
        }

        return new HasilPertandinganByJadwalResource($data);
    }

    public function getMedali() {}
}
