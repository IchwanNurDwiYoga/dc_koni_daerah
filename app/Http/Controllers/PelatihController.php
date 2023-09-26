<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Pelatih;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PelatihController extends Controller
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
            'nama' => 'required ',
            'nik' => 'required | unique:pelatih,nik',
            'email' => 'required | unique:pelatih,email',
            'nomor_hp' => 'required',
            'alamat' => 'required',
            'foto' => 'required',
            'cabor_id' => 'required'
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('coach')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pelatih');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/pelatih' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }


        Pelatih::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'foto' => $foto,
            'cabor_id' => $request->cabor_id
        ]);

        return to_route('coach')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelatih $pelatih)
    {
        $pelatih = Pelatih::orderBy('created_at', 'DESC')->with('cabor')->get();
        $cabor = Cabor::all();

        return Inertia::render('Coach', [
            'data' => $pelatih,
            'cabor' => $cabor
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelatih $pelatih)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pelatih = Pelatih::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.nik' => 'required | unique:pelatih,nik,' . $pelatih->id . ',id',
            'data.email' => 'required | unique:pelatih,email,' . $pelatih->id . ',id',
            'data.nomor_hp' => 'required',
            'data.alamat' => 'required',
            'data.cabor_id' => 'required'
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('coach')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $pelatih->foto;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pelatih');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/pelatih' . '/' . $name;
            }
        } else {
            $foto = $pelatih->foto;
        }

        $pelatih->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'email' => $request->data['email'],
            'nomor_hp' => $request->data['nomor_hp'],
            'alamat' => $request->data['alamat'],
            'foto' => $foto,
            'cabor_id' => $request->data['cabor_id']
        ]);


        return to_route('coach')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $image = Pelatih::find($id);
        $image_path = public_path() . $image->foto;

        if (file_exists($image_path)) {
            unlink($image_path);
        }


        Pelatih::destroy($id);

        return to_route('coach')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $image = Pelatih::find($id);
            $image_path = public_path() . $image->foto;

            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        Pelatih::whereIn('id', $ids)->delete();

        return to_route('coach')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('pelatih')->delete();

        $files = glob(public_path('/assets/img/pelatih/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('coach')->with('success', 'Data berhasil dikosongkan');
    }
}
