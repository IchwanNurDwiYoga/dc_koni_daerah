<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\CaborPeserta;
use App\Models\Event;
use App\Models\LinkLaporanPemeriksaanFisik;
use App\Models\PesertaEvent;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class CaborPesertaController extends Controller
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
            'cabor' => 'required'
        ]);

        if($validator->fails()){
            return to_route('sportsParticipant')->with('error', $validator->errors()->first());
        }

        $cabor = $request->cabor;
        foreach($cabor as $cabor_id){
            CaborPeserta::create([
                'event_id' => $request->event,
                'cabor_id' => $cabor_id
            ]);
        }
        return to_route('sportsParticipant')->with('success', 'Cabor Peserta Event berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(CaborPeserta $caborPeserta)
    {
        $cabor = Cabor::orderBy('nama')->get();
        $event = Event::orderBy('nama')->get();
        $caborPeserta = CaborPeserta::getByRoleCabor()
            ->with('cabor', 'event')->orderBy('created_at', 'desc')->get();
        $data = [];

        foreach($caborPeserta as $caborPst){
            $agendaLaporan = LinkLaporanPemeriksaanFisik::where('cabor_id', $caborPst->cabor_id)->with('agendaPemeriksaanFisik:id,nama_agenda')->orderBy('created_at', 'desc')->first();
            if($agendaLaporan !== null){
                $laporan = LinkLaporanPemeriksaanFisik::where('cabor_id', $caborPst->cabor_id)->where('agenda_pf_id', $agendaLaporan->agenda_pf_id)->with('cabor', 'agendaPemeriksaanFisik', 'nomorPertandingan:id,nomor')->orderBy('gender_atlet_cabor')->get();
                $data[] = ['caborPeserta'=>$caborPst, 'agenda_laporan'=>$agendaLaporan,'laporan'=>$laporan];
            }else{
                $laporan = LinkLaporanPemeriksaanFisik::where('cabor_id', $caborPst->cabor_id)->with('cabor', 'agendaPemeriksaanFisik')->orderBy('created_at', 'desc')->get();
                $data[] = ['caborPeserta'=>$caborPst, 'agenda_laporan'=>$agendaLaporan,'laporan'=>$laporan];
            }
        }


        return Inertia::render('SportsParticipant', [
            'data' => $data,
            'cabor' => $cabor,
            'event' => $event
        ]);
    }

    Public Function sportDetail($id)
    {
        $cabor = CaborPeserta::where('id', $id)->with('cabor', 'event')->first();
        $atlet = PesertaEvent::join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
        ->join('profil', 'profil.id', '=', 'atlet.profil_id')
        ->where('atlet.cabor_id', $cabor->cabor_id)
        ->select('profil.nama', 'profil.foto', 'atlet.id')
        ->get();
        return Inertia::render('SportParticipantDetail',[
            'data'=>$cabor,
            'atlet'=>$atlet
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CaborPeserta $caborPeserta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CaborPeserta $caborPeserta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        CaborPeserta::destroy($id);
        return to_route('sportsParticipant')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {

        $id = $request->ids;
        CaborPeserta::destroy($id);
        return to_route('sportsParticipant')->with('success', 'Data berhasil dihapus');
    }

    Public Function destroyAll()
    {
        DB::table('cabor_peserta_event')->delete();
        return to_route('sportsParticipant')->with('success', 'Seluruh data berhasil dihapus');
    }
}
