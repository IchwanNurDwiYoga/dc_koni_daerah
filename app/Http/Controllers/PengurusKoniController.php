<?php

namespace App\Http\Controllers;

use App\Models\PengurusKoni;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PengurusKoniController extends Controller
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
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'foto' => 'required',
            'alamat' => 'required',
            'nomor_hp' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'tempat_lahir' => 'required',
            'foto_ktp' => 'required',
            'nik' => 'required',
            'pendidikan' => 'required',
            'jabatan' => 'required'
        ]);

        $foto = '';
        $foto_ktp = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/assets/img/pengurus_koni');
            $image->move($destinationPath, $name);
            $foto = 'https://via.placeholder.com/150';
        } else {
            $foto = 'https://via.placeholder.com/150';
        }

        if ($request->foto_ktp )
        {
            $image = $request->file('foto_ktp');
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/assets/img/pengurus_koni');
            $image->move($destinationPath, $name);
            $foto_ktp = 'https://via.placeholder.com/150';
        } else {
            $foto_ktp = 'https://via.placeholder.com/150';
        }

        PengurusKoni::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'foto' => $foto,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'foto_ktp' => $foto_ktp,
            'nik' => $request->nik,
            'pendidikan' => $request->pendidikan,
            'jabatan' => $request->jabatan
        ]);

        // return data to_route admin with flash message success
        return redirect()->route('admin')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $data = PengurusKoni::all();

        return Inertia::render('Admin', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PengurusKoni $pengurusKoni)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PengurusKoni $pengurusKoni)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        PengurusKoni::destroy($id);

        return to_route('admin')->with('success', 'Data berhasil dihapus');
    }
}
