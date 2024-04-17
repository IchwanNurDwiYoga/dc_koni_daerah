<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KoniResources;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\CaborPeserta;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;

class CaborApiController extends Controller
{
    public function index()
    {
        $cabor = Cabor::orderBy('nama')->get();
        return new KoniResources(true, 'Data Cabor', $cabor);
    }
    public function caborDetail($id)
    {
        $cabor = Cabor::where('id', $id)->get();
        $atlet = Atlet::where('cabor_id', $id)->get();

        return new KoniResources(true, 'Data Atlet', $atlet);
    }

    public function getAtletCabor($id)
    {
        $atlet = Atlet::where('cabor_id', $id)->with('profil')->get();
        return new KoniResources(true, 'Data Atlet Cabor', $atlet);
    }

    // data event
    Public Function getCaborEvent()
    {
        $cabor = CaborPeserta::where('event_id', 62)
        ->join('cabor', 'cabor.id', '=', 'cabor_peserta_event.cabor_id')
        ->select('cabor.nama', 'cabor.id as cabor_id', 'cabor_peserta_event.*', 'cabor.foto')
        ->orderBy('cabor.nama')->get();
        return response()->json($cabor);
    }

    Public Function getPesertaEvent($event, $id)
    {
        $atlet = PesertaEvent::join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
        ->join('profil', 'profil.id', '=', 'atlet.profil_id')
        ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
        ->join('event', 'event.id', '=', 'peserta_event.event_id')
        ->where('event_id', $event)
        ->where('cabor_id', $id)
        ->select('profil.nama as nama_atlet', 'profil.jenis_kelamin', 'cabor.nama as cabor', 'profil.*')
        ->get();
        return response()->json($atlet);
    }

    public function getPesertaEventByCabor($id)
    {
        $pesertaEvent = PesertaEvent::where('event_id', 62)
        ->where('cabor_id', $id)
        ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
        ->join('profil', 'profil.id', '=', 'atlet.profil_id')
        ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
        ->select('profil.*', 'atlet.id as id_atlet', 'profil.id as profil_id', 'cabor.nama as nama_cabor', 'cabor.id as cabor_id')
        ->get();

        return response()->json($pesertaEvent);
    }

    Public Function getNamaCabor($id)
    {
        $cabor = Cabor::where('id', $id)->first();

        return response()->json($cabor);
    }
    
    Public Function search($name)
    {
        return Cabor::where('nama', 'like', '%'.$name.'%')->get();
    }
}
