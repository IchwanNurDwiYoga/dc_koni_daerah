<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\CaborPeserta;
use App\Models\Event;
use App\Models\JenisEvent;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PesertaEventController extends Controller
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
            'event' => 'required',
            'atlet' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('pesertaEvent')->with('error', $validator->errors()->first());
        }
        $atlet = $request->atlet;
        foreach ($atlet as $atlet_id) {
            PesertaEvent::create(
                [
                    'event_id' => $request->event,
                    'atlet_id' => $atlet_id
                ]
            );
        }

        return to_route('pesertaEvent')->with('success', 'Peserta Event berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(PesertaEvent $pesertaEvent)
    {
        $cabor = Cabor::getByRoleCabor()->orderBy('nama')->get();
        $event = Event::all();
        $jenis_event = JenisEvent::all();
        $pesertaEvent = PesertaEvent::getByRoleCabor()
            ->join('event', 'event.id', '=', 'peserta_event.event_id')
            ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
            ->join('profil', 'profil.id', '=', 'atlet.profil_id')
            ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
            ->select(
                'peserta_event.id AS id_peserta_event',
                'event.jenis',
                'event.nama AS nama_event',
                'cabor.nama AS nama_cabor',
                'profil.nama AS nama_atlet',
                'profil.tempat_lahir',
                'profil.tanggal_lahir',
                'profil.jenis_kelamin',
                'profil.status',
                'profil.agama',
                'profil.pekerjaan',
                'profil.pendidikan_terakhir',
                'profil.nik',
                'profil.alamat',
                'profil.provinsi',
                'profil.kabupaten',
                'profil.nomor_hp',
                'atlet.*',
            )
            ->orderBy('id', 'desc')
            ->get();

        return Inertia::render('Participant', [
            'data' => $pesertaEvent,
            'cabor' => $cabor,
            'event' => $event,
            'jenis_event' => $jenis_event
        ]);
    }

    public function showDetail($id)
    {
        $pesertaEvent = PesertaEvent::where('id', $id)->with('event', 'atlet', 'profil')->get();
        $data = DB::table('peserta_event')
            ->where('peserta_event.id', $id)
            ->join('event', 'event.id', '=', 'peserta_event.event_id')
            ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
            ->join('profil', 'atlet.profil_id', '=', 'profil.id')
            ->join('cabor', 'atlet.cabor_id', '=', 'cabor.id')
            ->select('event.nama AS nama_event', 'cabor.nama AS nama_cabor', 'profil.nama')
            ->get();
        return response()->json($data);
        return Inertia::render('ParticipantDetail', [
            'data' => $pesertaEvent,
        ]);
    }

    public function pesertaEventByCabor($id)
    {
        $data = PesertaEvent::where('cabor_id', $id)
            ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
            ->join('profil', 'profil.id', '=', 'atlet.profil_id')
            ->select('atlet.cabor_id as cabor_id', 'atlet.id as id_atlet', 'profil.nama as nama_atlet',)
            ->get();
        // $data = PesertaEvent::orderBy('atlet_id')->get();
        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PesertaEvent $pesertaEvent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PesertaEvent $pesertaEvent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        PesertaEvent::destroy($id);
        return to_route('pesertaEvent')->with('success', 'Peserta berhasil dihapus dari daftar');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        PesertaEvent::whereIn('id', $ids)->delete();

        return to_route('pesertaEvent')->with('success', 'Peserta berhasil dihapus dari daftar');
    }

    public function destroyAll()
    {
        DB::table('peserta_event')->delete();

        return to_route('pesertaEvent')->with(['success' => "Seluruh peserta telah dihapus"]);
    }

    public function getPesertaEventByEventCabor($event_id, $cabor_id)
    {
        // return response()->json([$event_id, $cabor_id]);
        $data = DB::table('peserta_event')
            ->join('event', 'event.id', '=', 'peserta_event.event_id')
            ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
            ->join('profil', 'atlet.profil_id', '=', 'profil.id')
            ->join('cabor', 'atlet.cabor_id', '=', 'cabor.id')
            ->where('event.id', $event_id)
            ->where('cabor.id', $cabor_id)
            ->select('event.nama AS nama_event', 'cabor.nama AS nama_cabor', 'profil.nama', 'atlet.id as id_atlet')
            ->get();
        return response()->json($data);
    }
}
