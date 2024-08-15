<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\JadwalPertandinganResource;
use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JadwalPertandinganApiController extends Controller
{
    Public Function getJadwalPertandingan()
    {
        $data = JadwalPertandingan::getByRoleCabor()
            ->join('cabor', 'cabor.id', '=', 'jadwal_pertandingan.cabor_id')
            ->join('venue_events', 'venue_events.id', '=', 'jadwal_pertandingan.venue_id')
            ->select("jadwal_pertandingan.*", 'cabor.nama as nama_cabor', 'venue_events.nama_venue')
            ->get();
        return new JadwalPertandinganResource($data);
    }

    Public Function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'event_id'=>'required',
            'cabor_id'=>'required',
            'venue_id'=>'required',
            'nomor_id'=>'required',
            'provinsi'=>'required',
            'kabupaten'=>'required',
            'alamat_lengkap_pertandingan'=>'required',
            'tanggal'=>'required',
            'jam_mulai'=>'required',
            'jam_selesai'=>'required',
        ]);

        if($validator->fails()) return response()->json(['error'=>true, 'message'=>$validator->errors()->all()]);

        $jadwal = JadwalPertandingan::create([
            [
                'event_id'=>$request->event_id,
                'cabor_id'=>$request->cabor_id,
                'venue_id'=>$request->venue_id,
                'nomor_id'=>$request->nomor_id,
                'provinsi'=>$request->provinsi,
                'kabupaten'=>$request->kabupaten,
                'alamat_lengkap_pertandingan'=>$request->alamat_lengkap_pertandingan,
                'tanggal'=>$request->tanggal,
                'jam_mulai'=>$request->jam_mulai,
                'jam_selesai'=>$request->jam_selesai,
                'keterangan'=>$request->keterangan,
        ]
        ]);

        return response()->json(['success'=>true, 'message'=>'Jadwal Pertandingan berhasil ditambah.', 'data'=>$jadwal->orderBy('created_at', 'desc')->first()]);

    }

    Public Function getJadwalDetail($id)
    {
        $jadwal = JadwalPertandingan::where('id', $id)->with('event:id,nama', 'cabor:id,nama', 'venueEvent')->first();
        $hasilPertandingan = HasilPertandingan::where('jadwal_id', $id)->with('cabor:id,nama', 'nomorPertandingan')->first();
        $nextMatch = JadwalPertandingan::where('jadwal_id', $id)->with('event:id,nama', 'cabor:id,nama', 'venueEvent')->first();

        return response()->json(['data'=>['jadwal'=>$jadwal, 'hasil'=>$hasilPertandingan, 'nextMatch'=>$nextMatch]]);
    }
}
