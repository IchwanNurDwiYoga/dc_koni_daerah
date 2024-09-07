<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Event;
use App\Models\JadwalPertandingan;
use App\Models\NomorPertandingan;
use App\Models\VenueEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class JadwalPertandinganController extends Controller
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
        // return response()->json(Auth::user()->name);
        $creator = Auth::user()->name;
        $validator = Validator::make($request->all(), [
            'event_id' => 'required',
            'cabor_id' => 'required',
            'nomor_pertandingan_id' => 'required',
            'tanggal' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('jadwalPertandingan')->with('error', $validator->errors()->all());
        }

        if ($request->nomor_pertandingan_id === 'baru') {
            $nomor = NomorPertandingan::create([
                'event_id' => $request->event_id,
                'cabor_id' => $request->cabor_id,
                'nomor' => $request->nomor_pertandingan_baru,
                'gender' => $request->gender,
            ]);

            JadwalPertandingan::create([
                'event_id' => $request->event_id,
                'cabor_id' => $request->cabor_id,
                'atlet_id' => json_encode($request->atlet_id),
                'venue_id' => $request->venue_id,
                'nomor_id' => $nomor->id,
                'provinsi' => $request->provinsi,
                'kabupaten' => $request->kabupaten,
                'alamat_lengkap_pertandingan' => $request->alamat_lengkap_pertandingan,
                'tanggal' => $request->tanggal,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'babak' => $request->babak,
                'pertandingan' => $request->pertandingan,
                'keterangan' => $request->keterangan,
                'created_by' => $creator
            ]);

            return to_route('jadwalPertandingan')->with('success', 'Berhasil Mendambahkan Jadwal Pertandingan.');
        }

        JadwalPertandingan::create([
            'event_id' => $request->event_id,
            'cabor_id' => $request->cabor_id,
            'atlet_id' => json_encode($request->atlet_id),
            'venue_id' => $request->venue_id,
            'nomor_id' => $request->nomor_pertandingan_id,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'alamat_lengkap_pertandingan' => $request->alamat_lengkap_pertandingan,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'babak' => $request->babak,
            'pertandingan' => $request->pertandingan,
            'keterangan' => $request->keterangan,
            'created_by' => $creator
        ]);

        return to_route('jadwalPertandingan')->with('success', 'Berhasil Mendambahkan Jadwal Pertandingan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(JadwalPertandingan $jadwalPertandingan)
    {
        $jadwal = JadwalPertandingan::getByRoleCabor()->with('cabor', 'event', 'nomor', 'venueEvent')->orderBy('tanggal', 'desc')->orderBy('jam_mulai', 'desc')->get();
        $event = Event::orderBy('nama')->where('id', 62)->get();
        $cabor = Cabor::getByRoleCabor()->orderBy('nama')->get();
        $venue = VenueEvent::orderBy('nama_venue')->get();
        return Inertia::render('JadwalPertandingan', [
            'data' => $jadwal,
            'event' => $event,
            'cabor' => $cabor,
            'venue' => $venue
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JadwalPertandingan $jadwalPertandingan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $creator = Auth::user()->name;
        $jadwal = JadwalPertandingan::where('id', $id)->first();
        $jadwal->update([
            'nomor_id'=>$request->nomor_id,
            'venue_id'=>$request->venue_id,
            'babak'=>$request->babak,
            'pertandingan'=>$request->pertandingan,
            'tanggal'=>$request->tanggal,
            'jam_mulai'=>$request->jam_mulai,
            'jam_selesai'=>$request->jam_selesai,
            'keterangan'=>$request->keterangan,
            'updated_by'=>$creator,
        ]);
        return to_route('jadwalPertandingan')->with('success', 'Data berhasil diubah');
    }

    Public Function updateAtlet($id, Request $request)
    {
        $creator = Auth::user()->name;
        $data = JadwalPertandingan::where('id', $id)->update([
            'atlet_id' => $request->atlet_id,
            'updated_by'=>$creator,

        ]);

        return to_route('jadwalPertandingan')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // JadwalPertandingan::where('id', $id)->delete();
        try {
            JadwalPertandingan::destroy($id);
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('jadwalPertandingan')->with('error', 'Data gagal dihapus karena sedang digunakan');
            }else{
                return to_route('jadwalPertandingan')->with('error', 'Ada kesalahan saat menghapus data');
            }
        }
        return to_route('jadwalPertandingan')->with('success', 'Jadwal Berhasil Dihapus');
    }
}
