<?php

namespace App\Http\Controllers;

use App\Models\PengurusKoni;
use App\Models\Satlak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

use function Termwind\render;

class SatlakController extends Controller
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
        $validator = Validator::make($request->all(), [
            'pengurus' => 'required',
            'posisi' => 'required'
        ]);

        if($validator->fails()){
            return to_route('satlak')->with('error', $validator->errors()->first());
        }

        Satlak::create([
            'pengurus_id' => $request->pengurus,
            'posisi' => $request->posisi
        ]);
        return
        to_route('satlak')->with('success', 'Panitia Satlak berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Satlak $satlak)
    {
        $data = Satlak::join('pengurus_koni', 'pengurus_koni.id', '=', 'satlak.pengurus_id')
        ->join('unit', 'unit.id', '=', 'pengurus_koni.unit_id')
        ->join('profil', 'profil.id', '=', 'pengurus_koni.profil_id')
        ->join('jabatan', 'jabatan.id', '=', 'pengurus_koni.jabatan_id')
        ->select('satlak.id', 'satlak.posisi', 'profil.nama AS nama_pengurus', 'jabatan.nama AS jabatan', 'unit.nama AS unit' )
        ->get();

        $pengurus = PengurusKoni::join('profil', 'profil.id', '=', 'pengurus_koni.profil_id')
        ->select('profil.nama', 'pengurus_koni.id AS pengurus_id')
        ->orderBy('nama')->get();
        return Inertia::render('Satlak',[
            'data' => $data,
            'pengurus' => $pengurus
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Satlak $satlak)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Satlak $satlak)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Satlak::destroy($id);
        return to_route('satlak')->with('success', 'Anggoata berhasil dihapus');
    }

    Public Function destroySelected(Request $request)
    {
        $id = $request->ids;

        Satlak::whereIn('id', $id)->delete();
        return to_route('satlak')->with('success', 'Anggoata berhasil dihapus');

    }

    Public Function destroyAll()
    {
        DB::table('satlak')->delete();
        return to_route('satlak')->with('success', 'Semua anggoata berhasil dihapus');
    }
}
