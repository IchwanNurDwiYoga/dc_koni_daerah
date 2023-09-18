<?php

namespace App\Http\Controllers;

use App\Models\Wasit;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WasitController extends Controller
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
    public function show(Wasit $wasit)
    {
        return Inertia::render('Referee', [
            'wasit' => $wasit
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Wasit $wasit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Wasit $wasit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Wasit $wasit)
    {
        //
    }
}
