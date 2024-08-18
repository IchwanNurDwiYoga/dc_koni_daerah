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
    Public Function create(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'cabor_id' => 'required',
            'event_id' => 'required',
            'nomor_id' => 'required',
            'babak' => 'required',
            'peringkat' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['error'=>true, 'message'=>$validator->errors()->all()]);
        }

        if($request->lanjut === 'ya'){
            $jadwal = JadwalPertandingan::where('id', $request->jadwal_id)->first();
            $jadwalNew = JadwalPertandingan::create([
                'jadwal_id'=>$request->jadwal_id,
                'event_id'=> $jadwal->event_id,
                'cabor_id'=> $request->cabor_id,
                'venue_id'=>$jadwal->venue_id,
                'nomor_id'=> $jadwal->nomor_id,
                'provinsi'=> $jadwal->provinsi,
                'kabupaten'=> $jadwal->kabupaten,
                'alamat_lengkap_pertandingan'=> $jadwal->alamat_lengkap_pertandingan,
                'tanggal'=> $request->tanggal,
                'jam_mulai'=> $request->jam_mulai,
                'jam_selesai'=> $request->jam_selesai,
                'keterangan'=> $request->keterangan,
            ]);

            $hasil = HasilPertandingan::create([
                'jadwal_id' => $request->jadwal_id,
                'cabor_id' => $request->cabor_id,
                'event_id' => $request->event_id,
                'nomor_id' => $request->nomor_id,
                'babak' => $request->babak,
                'peringkat' => $request->peringkat,
                'medali' => $request->medali,
            ]);

            return response()->json(['success'=>true, 'message'=>'Hasli pertandingan berhasil disimpan.', 'hasil'=>$hasil->orderBy('created_at', 'desc')->first(), 'next_match'=>$jadwalNew]);
        }

        $hasil = HasilPertandingan::create([
            'jadwal_id' => $request->jadwal_id,
            'cabor_id' => $request->cabor_id,
            'event_id' => $request->event_id,
            'nomor_id' => $request->nomor_id,
            'babak' => $request->babak,
            'peringkat' => $request->peringkat,
            'medali' => $request->medali,
        ]);

        return response()->json(['success'=>true, 'message'=>'Hasli pertandingan berhasil disimpan.', 'data'=>$hasil->orderBy('created_at', 'desc')->first()]);
    }

    Public Function getHasilPertandingan()
    {
        $data = HasilPertandingan::getByRoleCabor()->with('jadwal', 'cabor:id,nama', 'nomorPertandingan', 'event:id,nama')->get();
        return new HasilPertandinganResource($data);
    }

    Public Function getHasilPertandinganByJadwal($id)
    {
        $data = HasilPertandingan::where('jadwal_id', $id)
        ->with('nomor:id,nomor', 'cabor:id,nama')
        ->orderBy('created_at', 'desc')->first();

        if($data==null){
            return response()->json(['data'=>null]);
        }

        return new HasilPertandinganByJadwalResource($data);
    }

    Public Function getMedali()
    {

    }
}
