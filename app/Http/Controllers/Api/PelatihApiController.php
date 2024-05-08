<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PelatihDetailResource;
use App\Http\Resources\PelatihResource;
use App\Models\Pelatih;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class PelatihApiController extends Controller
{

    Public Function totalPelatih()
    {
        $total = Pelatih::count();
        return response()->json(['total_pelatih'=>$total]);
    }

    Public Function allCoach()
    {
        $pelatih = Pelatih::with('profil:id,nama', 'cabor:id,nama,foto')->get();
        return PelatihResource::collection($pelatih);
    }

    Public Function pelatihDetail($id)
    {
        $pelatih = Pelatih::with('profil:id,nama,gelar_depan,gelar_belakang,foto,alamat')->findOrFail($id);
        $prestasi = Prestasi::where('pelatih_id', $id)->with('event:id,nama','nomor_pertandingan:id,nomor,gender','fase:id,fase')
        // ->select('')
        ->get();
        return new PelatihDetailResource(['pelatih'=>$pelatih, 'prestasi_pelatih'=>$prestasi]);
    }
}
