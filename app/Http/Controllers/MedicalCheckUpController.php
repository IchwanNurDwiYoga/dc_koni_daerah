<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Profil;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MedicalCheckUpController extends Controller
{
    Public Function getBlankoMCUAtlet($id)
    {
        $atlet = Atlet::where('id', $id)->with('profil')->first();
        return Inertia::render('BlankoMCUAtlet', [
            'data' => $atlet
        ]);
    }
}
