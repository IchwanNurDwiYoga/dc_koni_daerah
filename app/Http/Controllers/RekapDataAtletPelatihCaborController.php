<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Pelatih;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RekapDataAtletPelatihCaborController extends Controller
{
    public function index()
    {
        $cabors = Cabor::orderBy('nama')->get();

        $rekapData = [];

        foreach ($cabors as $cabor) {
            $caborId = $cabor->id;

            $rekapData[$caborId] = [
                'cabor_id' => $caborId,
                'nama_cabor' => $cabor->nama,
                'atlet' => 0,
                'pelatih' => 0
            ];

            $atlets = Atlet::where('cabor_id', $caborId)->get();
            foreach ($atlets as $atlet) {
                switch ($atlet->cabor_id) {
                    case $caborId:
                        $rekapData[$caborId]['atlet']++;
                        break;
                }
            }

            $coachs = Pelatih::where('cabor_id', $caborId)->get();
            foreach ($coachs as $coach) {
                switch ($coach->cabor_id) {
                    case $caborId:
                        $rekapData[$caborId]['pelatih']++;
                        break;
                }
            }
        }

        return Inertia::render('RekapDataCabor', ['data' => $rekapData]);
    }
}
