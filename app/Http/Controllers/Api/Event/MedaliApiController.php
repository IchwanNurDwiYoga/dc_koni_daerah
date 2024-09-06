<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\RekapMedaliPONResource;
use App\Models\Cabor;
use App\Models\CaborPeserta;
use App\Models\Event;
use App\Models\HasilPertandingan;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class MedaliApiController extends Controller
{
    Public Function getMedali()
    {

        $caboress = Cabor::getByRoleCabor()->withCount(['hasilPertandingan as emas'=>function ($querry){
            $querry->where('medali', 'emas');
        }, 'hasilPertandingan as perak'=>function($querry){
            $querry->where('medali','perak');
        }, 'hasilPertandingan as perunggu'=>function($querry){
            $querry->where('medali','perunggu');
        }])->orderBy('emas', 'desc')->orderBy('perak', 'desc')->orderBy('perunggu', 'desc')->get();
        return RekapMedaliPONResource::collection($caboress);
        // return response()->json($caboress);

        // $cabors = CaborPeserta::getByRoleCabor()->with('cabor:id,nama')->get();

        // // Initialize an array to store the total medals for each cabor
        // $totalMedals = [];

        // // Loop through all cabang olahraga
        // foreach ($cabors as $cabor) {
        //     $caborId = $cabor->cabor_id;
        //     $caborName = $cabor->cabor->nama;

        //     // Initialize counters for each medal type
        //     $totalMedals[$caborId] = [
        //         'cabor_id' => $caborId,
        //         'cabor' => $cabor->cabor->nama,
        //         'emas' => 0,
        //         'perak' => 0,
        //         'perunggu' => 0,
        //     ];

        //         $prestasi = HasilPertandingan::where('cabor_id', $caborId)
        //             ->get();

        //     // Loop through the Prestasi data and calculate total medals for each cabor
        //     foreach ($prestasi as $prestasiItem) {
        //         switch (strtoupper($prestasiItem->medali)) {
        //             case 'EMAS':
        //                 $totalMedals[$caborId]['emas']++;
        //                 break;
        //             case 'PERAK':
        //                 $totalMedals[$caborId]['perak']++;
        //                 break;
        //             case 'PERUNGGU':
        //                 $totalMedals[$caborId]['perunggu']++;
        //                 break;
        //         }
        //     }
        // }

        // // Return the total medals array
        // // return $totalMedals;
        // return new RekapMedaliPONResource($totalMedals);
    }

    Public Function getTotalMedali()
    {
        // $prestasis = HasilPertandingan::where('event_id', 62)->get();
        // $totalMedals = [];

        // return response()->json($prestasis);

        // foreach($prestasis as $prestasi){
            $totalMedals = [
                'emas' => 0,
                'perak' => 0,
                'perunggu' => 0,
            ];

            $prestasis = HasilPertandingan::where('event_id', 62)->get();
            foreach($prestasis as $prestasi){
                switch (strtoupper($prestasi->medali)) {
                    case 'EMAS':
                        $totalMedals['emas']++;
                        break;
                    case 'PERAK':
                        $totalMedals['perak']++;
                        break;
                    case 'PERUNGGU':
                        $totalMedals['perunggu']++;
                        break;
                }
            }
        // }

        return response()->json(['data'=>$totalMedals]);
    }
}
