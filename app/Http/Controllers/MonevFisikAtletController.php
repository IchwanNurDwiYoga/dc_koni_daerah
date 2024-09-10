<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\MonevFisikAtlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class MonevFisikAtletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cabor = Cabor::getByRoleCabor()->get();
        $atlet = Atlet::with('profil')->get();
        $monev = MonevFisikAtlet::with('cabor', 'profil')->orderBy('created_at', 'desc')->get();
        return Inertia::render('MonevFisikAtlet',[
            'data' => $monev,
            'atlet' => $atlet,
            'cabor' => $cabor
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */

     Public Function getAtletCabor($caborId)
     {
        $atlet = Atlet::where('cabor_id', $caborId)->with('profil')->get();
        return response()->json($atlet);
     }
     Public Function getAtletDetail($id)
     {
        $atlet = Atlet::where('id', $id)->with('profil')->first();
        return response()->json($atlet);
     }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'tinggi' => 'required',
            'berat' => 'required',
            'tahun_lahir' => 'required',
            'usia' => 'required',
            'cabor_id' => 'required',
            'hrmax'=> 'required',
            'vo2max_baseline'=> 'required',
            'tl_vo2max'=> 'required',
            'max_load'=> 'required',
            'max_duration'=>'required'
        ]);

        if($validator->fails()){
            return to_route('monevFisikAtlet')->with('error', $validator->errors()->all());
        }

        $creator = Auth::user()->name;

        MonevFisikAtlet::create([
            'cabor_id' => $request->cabor_id, 
            'atlet_id' => $request->atlet_id,
            'profil_id' => $request->profil_id,
            'tinggi' => $request->tinggi,
            'berat' => $request->berat,
            'tahun_lahir' => $request->tahun_lahir,
            'usia' => $request->usia,
            'hrmax'=> $request->hrmax,
            'vo2max_baseline'=> $request->vo2max_baseline,
            'max_load'=> $request->max_load,
            'top_line_vo2max'=> $request->tl_vo2max,
            'max_duration_per_sesion'=>$request->max_duration,
            'updated_by'=>$creator
        ]);

        return to_route('monevFisikAtlet')->with('success', 'beshasil menambahkan data monev untuk atlet '.$request->nama);

    }

    /**
     * Display the specified resource.
     */
    public function show(MonevFisikAtlet $monevFisikAtlet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MonevFisikAtlet $monevFisikAtlet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request,)
    {

        $creator = Auth::user()->name;

        MonevFisikAtlet::where('id', $id)->update([
            'vo2max_baseline'=> $request->vo2max_baseline,
            'max_load'=> $request->max_load,
            'top_line_vo2max'=> $request->top_line_vo2max,
            'max_duration_per_sesion'=>$request->max_duration_per_sesion,
            'updated_by'=>$creator

        ]);

        return to_route('monevFisikAtlet')->with(['success' => "Data Berhasil Diubah"]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MonevFisikAtlet::find($id)->delete();
        return to_route('monevFisikAtlet')->with(['success' => "Data Berhasil Dihapus"]);

    }
}
