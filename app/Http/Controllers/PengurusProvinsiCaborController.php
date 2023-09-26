<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\PengurusProvinsiCabor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'nik' => 'required | unique:pengurus_provinsi_cabor,nik',
            'jabatan' => 'required',
            'masa_bakti' => 'required',
            'alamat' => 'required',
            'foto' => 'required',
            'foto_ktp' => 'required',
            'cabor_id' => 'required'
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('sports-admin')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pengurus_provinsi_cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/pengurus_provinsi_cabor' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }

        if ($request->foto_ktp )
        {
            $image = $request->file('foto_ktp');
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pengurus_provinsi_cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = '/assets/img/pengurus_provinsi_cabor' . '/' . $name;
            }
        } else {
            $foto_ktp = 'https://via.placeholder.com/300x200';
        }

        PengurusProvinsiCabor::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'masa_bakti' => $request->masa_bakti,
            'alamat' => $request->alamat,
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
            'cabor_id' => $request->cabor_id
        ]);

        return to_route('sports-admin')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(PengurusProvinsiCabor $pengurusProvinsiCabor)
    {
        $pengurusProvinsiCabor = PengurusProvinsiCabor::orderBy('created_at', 'desc')->with('cabor')->get();
        $cabor = Cabor::all();

        return Inertia::render('SportsAdministrator', [
            'data' => $pengurusProvinsiCabor,
            'cabor' => $cabor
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
    public function update(Request $request, $id)
    {
        $pengurusProvinsiCabor = PengurusProvinsiCabor::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.nik' => 'required | unique:pengurus_provinsi_cabor,nik,' . $pengurusProvinsiCabor->id,
            'data.jabatan' => 'required',
            'data.masa_bakti' => 'required',
            'data.alamat' => 'required',
            'data.foto' => 'required',
            'data.foto_ktp' => 'required',
            'data.cabor_id' => 'required'
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('sports-admin')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $pengurusProvinsiCabor->foto;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pengurus_provinsi_cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/pengurus_provinsi_cabor' . '/' . $name;
            }
        } else {
            $foto = $pengurusProvinsiCabor->foto;
        }

        if ($request->data['is_photo_ktp_removed']) {
            $image_path = public_path() . $pengurusProvinsiCabor->foto_ktp;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto_ktp'];
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pengurus_provinsi_cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = '/assets/img/pengurus_provinsi_cabor' . '/' . $name;
            }
        } else {
            $foto_ktp = $pengurusProvinsiCabor->foto_ktp;
        }


        $pengurusProvinsiCabor->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'jabatan' => $request->data['jabatan'],
            'masa_bakti' => $request->data['masa_bakti'],
            'alamat' => $request->data['alamat'],
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
            'cabor_id' => $request->data['cabor_id']
        ]);


        return to_route('sports-admin')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $image = PengurusProvinsiCabor::find($id);
        $image_path = public_path() . $image->foto;
        $image_path_ktp = public_path() . $image->foto_ktp;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        if (file_exists($image_path_ktp)) {
            unlink($image_path_ktp);
        }

        PengurusProvinsiCabor::destroy($id);

        return to_route('sports-admin')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $image = PengurusProvinsiCabor::find($id);
            $image_path = public_path() . $image->foto;
            $image_path_ktp = public_path() . $image->foto_ktp;

            if (file_exists($image_path)) {
                unlink($image_path);
            }

            if (file_exists($image_path_ktp)) {
                unlink($image_path_ktp);
            }
        }

        PengurusProvinsiCabor::whereIn('id', $ids)->delete();

        return to_route('sports-admin')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('pengurus_provinsi_cabor')->delete();

        $files = glob(public_path('/assets/img/pengurus_provinsi_cabor/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('sports-admin')->with('success', 'Data berhasil dikosongkan');
    }
}
