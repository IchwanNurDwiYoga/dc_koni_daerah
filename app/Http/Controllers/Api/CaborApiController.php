<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CaborDetailResource;
use App\Http\Resources\CaborResource;
use App\Http\Resources\KoniResources;
use App\Http\Resources\ProfilAtletResource;
use App\Http\Resources\ProfilPelatihResource;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\CaborPeserta;
use App\Models\Pelatih;
use App\Models\PesertaEvent;
use App\Models\Prestasi;
use App\Models\Wasit;
use Illuminate\Http\Request;

class CaborApiController extends Controller
{

    Public Function totalCabor()
    {
        $total = Cabor::count();
        return response()->json(['total_cabor'=>$total]);
    }

    Public Function totalWasit()
    {
        $total = Wasit::count();
        return response()->json(['total_wasit'=>$total]);
    }

    public function index()
    {
        $cabor = Cabor::orderBy('nama')->get();
        return CaborResource::collection($cabor);
    }
    public function caborDetail($id)
    {
        $cabor = Cabor::findOrFail($id);
        $atlet = Atlet::where('cabor_id', $id)
                ->with('profil:id,nama')
                ->get();
        $total_atlet_cabor = Atlet::where('cabor_id', $id)->count();
        $pelatih = Pelatih::where('cabor_id', $id)
                ->with('profil:id,nama')
                ->get();

        return new CaborDetailResource(['cabor'=>$cabor, 'total_atlet'=>$total_atlet_cabor, 'atlet'=>$atlet, 'pelatih'=>$pelatih]);
    }

    Public Function profilPelatih($id)
    {
        $pelatih = Pelatih::with('profil', 'cabor')->findOrFail($id);
        $atlet = Atlet::with('profil:id,nama')->where('pelatih_id', $id)->get();
        $prestasi = Prestasi::where('pelatih_id', $id)
            ->with('event:id,nama', 'nomor_pertandingan:id,nomor,gender', 'fase:id,fase')
            ->get();

        return new ProfilPelatihResource([
            'pelatih'=>$pelatih, 
            'atlet'=>$atlet, 
            'prestasi'=>$prestasi
        ]);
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
