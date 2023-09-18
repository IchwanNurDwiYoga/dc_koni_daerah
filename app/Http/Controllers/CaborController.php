<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CaborController extends Controller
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
    public function show(Cabor $cabor)
    {
        return Inertia::render('Sports', [
            'cabor' => $cabor
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cabor $cabor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cabor $cabor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cabor $cabor)
    {
        //
    }
}
