<?php

namespace App\Http\Controllers;

use App\Http\Resources\NomorPertandinganResource;
use App\Models\NomorPertandingan;
use Illuminate\Http\Request;

class NomorPertandinganApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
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
    public function show(NomorPertandingan $nomorPertandingan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NomorPertandingan $nomorPertandingan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NomorPertandingan $nomorPertandingan)
    {
        //
    }

    Public Function getNomorPertandingan($id)
    {
        $nomorPpertandingan = NomorPertandingan::where('event_id', 62)->where('cabor_id', $id)->get();
        return response()->json($nomorPpertandingan);
    }

    Public Function getNomorPertandingans()
    {
        $data = NomorPertandingan::where('event_id', 62)->with('cabor:id,nama')->get();
        return NomorPertandinganResource::collection($data);

    }
}
