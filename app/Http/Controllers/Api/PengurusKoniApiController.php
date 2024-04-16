<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PengurusKoni;
use Illuminate\Http\Request;

class PengurusKoniApiController extends Controller
{
    Public Function getPengurusKoni()
    {
        $pengurusKoni = PengurusKoni::with('profil', 'jabatan', 'unit')->orderBy('unit_id')->orderBy('jabatan_id')->get();
        return response()->json($pengurusKoni);
    }
}
