<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\AtletEventResource;
use App\Http\Resources\AtletResource;
use App\Http\Resources\CaborEventResource;
use App\Models\Atlet;
use App\Models\CaborPeserta;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;

class CaborEventApiController extends Controller
{
    Public Function getCaborPesertaEvent()
    {
        $cabor = CaborPeserta::getByRoleCabor()->where('event_id', 62)
        ->join('cabor', 'cabor.id', '=', 'cabor_peserta_event.cabor_id')
        ->select('cabor.nama', 'cabor.id as cabor_id', 'cabor_peserta_event.*', 'cabor.foto')
        ->orderBy('cabor.nama')->get();
        return new CaborEventResource($cabor);
    }
   
    Public Function getCaborPesertaEvent2()
    {
        $cabor = CaborPeserta::getByRoleCabor()->where('event_id', 62)
        ->join('cabor', 'cabor.id', '=', 'cabor_peserta_event.cabor_id')
        ->select('cabor.nama', 'cabor.id as cabor_id', 'cabor_peserta_event.*', 'cabor.foto')
        ->orderBy('cabor.nama')->get();
        return response()->json($cabor);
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

        return new CaborEventResource($pesertaEvent);
    }

    public function showDetail($id)
    {
        $data = Atlet::where('atlet.id', $id)
            ->join('profil', 'profil.id', '=', 'atlet.profil_id')
            ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
            ->select('profil.*', 'atlet.*',  'cabor.nama AS nama_cabor', 'cabor.foto AS foto_cabor', 'atlet.id AS atlet_id', 'cabor.id AS id_cabor')
            ->first();
        return new AtletEventResource($data);
    }
}
