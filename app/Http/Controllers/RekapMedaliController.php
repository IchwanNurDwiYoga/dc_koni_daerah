<?php

namespace App\Http\Controllers;

use App\Http\Resources\RekapMedaliPONResource;
use App\Models\Cabor;
use App\Models\CaborPeserta;
use App\Models\Event;
use App\Models\HasilPertandingan;
use App\Models\RekapMedali;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class RekapMedaliController extends Controller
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(RekapMedali $rekapMedali)
    {
        $event = Event::orderBy('tanggal_mulai', 'desc')->get();
        return Inertia::render('RekapMedali', [
            'event' => $event
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RekapMedali $rekapMedali)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RekapMedali $rekapMedali)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RekapMedali $rekapMedali)
    {
        //
    }

    public function rekapByEvent($id)
    {
        $cabors = CaborPeserta::where('event_id', $id)->with('cabor:id,nama')->withCount([
            'hasilPertandingan as emas'
            => function ($querry) {
                $querry->where('medali', 'emas');
            },
            'hasilPertandingan as perak'
            =>
            function ($querry) {
                $querry->where('medali', 'perak');
            },
            'hasilPertandingan as perunggu' => function ($querry) {
                $querry->where('medali', 'perunggu');
            }
        ])->orderBy('emas', 'desc')->orderBy('perak', 'desc')->orderBy('perunggu', 'desc')->get();

        return response()->json($cabors);
    }

    Public Function totalMedalByEvent($id)
    {
        $totalMedals = [
            'emas' => 0,
            'perak' => 0,
            'perunggu' => 0,
        ];

        $prestasis = HasilPertandingan::where('event_id', $id)->get();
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

        return response()->json($totalMedals);
    }

    Public Function TargetMedali($id)
    {
        $event = Event::where('id', $id)->first();
        return response()->json($event);
    }

    Public Function targetByCabor($id)
    {
        $data = CaborPeserta::where('event_id', $id)->get();

        $taget = [];

        foreach($data as $targetMedal){
            array_push($taget, $targetMedal->target_medali_cabor);
        }

        $totalTarget = array_sum($taget);
        return response()->json($totalTarget);
    }

    Public Function targetByTimAhli($id)
    {
        $data = CaborPeserta::where('event_id', $id)->get();

        $taget = [];

        foreach($data as $targetMedal){
            array_push($taget, $targetMedal->target_medali_tim_ahli);
        }

        $totalTarget = array_sum($taget);
        return response()->json($totalTarget);
    }

    Public Function targetByCaborAddMedal($id, Request $request)
    {

        $cabor = CaborPeserta::where('id', $id)->with('cabor:id,nama')->first();
        CaborPeserta::where('id', $id)->update([
            'target_medali_cabor'=> $request->target
        ]);
        
        return to_route('rekapMedali')->with('success', 'Target Cabor '.$cabor->cabor->nama.' ditambah');
    }
    
    Public Function targetByCaborRemoveMedal($id, Request $request)
    {

        $cabor = CaborPeserta::where('id', $id)->with('cabor:id,nama')->first();
        CaborPeserta::where('id', $id)->update([
            'target_medali_cabor'=> $request->target
        ]);
        
        return to_route('rekapMedali')->with('error', 'Target Cabor '.$cabor->cabor->nama.' dikurangi');
    }


    Public Function targetByTimAhliAddMedal($id, Request $request)
    {

        $cabor = CaborPeserta::where('id', $id)->with('cabor:id,nama')->first();
        CaborPeserta::where('id', $id)->update([
            'target_medali_tim_ahli'=> $request->target
        ]);
        
        return to_route('rekapMedali')->with('success', 'Target Cabor '.$cabor->cabor->nama.' ditambah');
    }
    
    Public Function targetByTimAhliRemoveMedal($id, Request $request)
    {

        $cabor = CaborPeserta::where('id', $id)->with('cabor:id,nama')->first();
        CaborPeserta::where('id', $id)->update([
            'target_medali_tim_ahli'=> $request->target
        ]);
        
        return to_route('rekapMedali')->with('error', 'Target Cabor '.$cabor->cabor->nama.' dikurangi');
    }
}
