<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\AtletListJadwalResource;
use App\Http\Resources\JadwalPertandinganResource;
use App\Models\Atlet;
use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JadwalPertandinganApiController extends Controller
{
    Public Function getJadwalPertandingan()
    {
        $data = JadwalPertandingan::getByRoleCabor()
        ->with('cabor', 'nomor', 'venueEvent')->orderBy('created_at', 'desc')->get();
        return JadwalPertandinganResource::collection($data);
    }

    Public Function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'jadwal_id'=>'required',
            'tanggal'=>'required',
            'jam_mulai'=>'required',
            'jam_selesai'=>'required',
        ]);

        if($validator->fails()) return response()->json(['error'=>true, 'message'=>$validator->errors()->all()]);

        $jadwal = JadwalPertandingan::where('id', $request->jadwal_id)->first();
            $jadwalNew = JadwalPertandingan::create([
                'jadwal_id'=>$request->jadwal_id,
                'event_id'=> $jadwal->event_id,
                'cabor_id'=> $jadwal->cabor_id,
                'atlet_id'=> $jadwal->atlet_id,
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

        // $jadwal = JadwalPertandingan::create([
        //     [
        //         'event_id'=>$request->event_id,
        //         'cabor_id'=>$request->cabor_id,
        //         'venue_id'=>$request->venue_id,
        //         'nomor_id'=>$request->nomor_id,
        //         'provinsi'=>$request->provinsi,
        //         'kabupaten'=>$request->kabupaten,
        //         'alamat_lengkap_pertandingan'=>$request->alamat_lengkap_pertandingan,
        //         'tanggal'=>$request->tanggal,
        //         'jam_mulai'=>$request->jam_mulai,
        //         'jam_selesai'=>$request->jam_selesai,
        //         'keterangan'=>$request->keterangan,
        // ]
        // ]);

        return response()->json(['success'=>true, 'message'=>'Jadwal Pertandingan berhasil ditambah.', 'data'=>$jadwalNew->orderBy('created_at', 'desc')->first()]);

    }

    Public Function getJadwalDetail($id)
    {
        $nextMatch = JadwalPertandingan::where('jadwal_id', $id)->with('event:id,nama', 'cabor:id,nama', 'venueEvent')->orderBy('created_at', 'desc')->first();
        if($nextMatch==null){
            return response()->json(['data'=>null]);
        }
        return new JadwalPertandinganResource($nextMatch);
    }

    Public Function getJadwalDetailListAtlet($id)
    {
        $jadwal = JadwalPertandingan::where('id', $id)->first();
        $atlet_ids = json_decode($jadwal->atlet_id);
        $namaAtlet = [];
        foreach($atlet_ids as $atlet_id){
            $atlet = Atlet::where('id', $atlet_id)->with('profil:id,nama')->first();
            array_push($namaAtlet, ['nama'=>$atlet->profil->nama, 'foto'=>$atlet->profil->foto_image]);
        }
        return new AtletListJadwalResource($namaAtlet);
        // foreach($jadwal->)
    
    }
}
