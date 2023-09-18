<?php

namespace App\Http\Controllers;

use App\Models\PengurusProvinsiCabor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PengurusProvinsiCaborController extends Controller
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
    public function show(PengurusProvinsiCabor $pengurusProvinsiCabor)
    {
        return Inertia::render('SportsAdministrator', [
            'pengurusProvinsiCabor' => $pengurusProvinsiCabor
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PengurusProvinsiCabor $pengurusProvinsiCabor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PengurusProvinsiCabor $pengurusProvinsiCabor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PengurusProvinsiCabor $pengurusProvinsiCabor)
    {
        //
    }
}
