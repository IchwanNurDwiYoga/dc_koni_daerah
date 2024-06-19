<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\PengurusProvinsiCabor;
use App\Models\Profil;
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
        if($request->foto !== null && $request->foto_ktp !== null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required',
                'fotoFile' => ['mimes:jpg,jpeg,svg,png,gif', 'max:1024'],
                'foto_ktpFile' => ['mimes:jpg,jpeg,svg,png,gif', 'max:1024']
            ]);
        }else if($request->foto !== null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required',
                'fotoFile' => ['mimes:jpg,jpeg,svg,png,gif', 'max:1024'],
            ]);
        }else if($request->foto_ktp !== null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required',
                'foto_ktpFile' => ['mimes:jpg,jpeg,svg,png,gif', 'max:1024']
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required'
            ]);
        }
        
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
                $destinationPath = storage_path('app/public/pengurus_provinsi_cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto = 'pengurus_provinsi_cabor' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }

        if ($request->foto_ktp )
        {
            $image = $request->file('foto_ktp');
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/pengurus_provinsi_cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = 'pengurus_provinsi_cabor' . '/' . $name;
            }
        } else {
            $foto_ktp = 'https://via.placeholder.com/300x200';
        }

        $profil = Profil::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'alamat' => $request->alamat == '' ? '-' : $request->alamat,
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
        ]);

        PengurusProvinsiCabor::create([
            'cabor_id' => $request->cabor_id,
            'masa_bakti' => $request->masa_bakti == '' ? '-' : $request->masa_bakti,
            'profil_id' => $profil->id,
            'jabatan' => $request->jabatan,
        ]);

        return to_route('sports-admin')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(PengurusProvinsiCabor $pengurusProvinsiCabor)
    {
        $pengurusProvinsiCabor = PengurusProvinsiCabor::getByRoleCabor()
        ->orderBy('created_at', 'desc')->with('cabor')->with('profil')->get();
        $cabor = Cabor::getByRoleCabor()->orderBy('nama')->get();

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
        $profil = Profil::find($pengurusProvinsiCabor->profil_id);

        if($request->data['fotoFile'] !== null && $request->data['foto_ktpFile'] !== null){
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id,
                'data.cabor_id' => 'required',
                'data.fotoFile' => ['mimes:jpg,jpeg,png,svg,gi', 'max:1024'],
                'data.foto_ktpFile' => ['mimes:jpg,jpeg,png,svg,gi', 'max:1024']
            ]);
        }else if($request->data['fotoFile'] !== null){
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id,
                'data.cabor_id' => 'required',
                'data.fotoFile' => ['mimes:jpg,jpeg,png,svg,gi', 'max:1024']
            ]);
        }else if($request->data['foto_ktpFile'] !== null){
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id,
                'data.cabor_id' => 'required',
                'data.foto_ktpFile' => ['mimes:jpg,jpeg,png,svg,gi', 'max:1024']
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id,
                'data.cabor_id' => 'required',
            ]);
        }

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('sports-admin')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $pengurusProvinsiCabor->profil->foto;
            if (file_exists($image_path && !is_dir($image_path))) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/pengurus_provinsi_cabor');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = 'pengurus_provinsi_cabor' . '/' . $name;
                }
            }else{
                $foto = 'https://via.placeholder.com/150';
            }
        } else {
            $foto = $pengurusProvinsiCabor->profil->foto;
        }

        if ($request->data['is_photo_ktp_removed']) {
            $image_path = public_path() . $pengurusProvinsiCabor->profil->foto_ktp;
            if (file_exists($image_path) && !is_dir($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto_ktp'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/pengurus_provinsi_cabor');
                    $uploadedFile->move($destinationPath, $name);
                    $foto_ktp = 'pengurus_provinsi_cabor' . '/' . $name;
                }
            }else{
                $foto_ktp = 'https://via.placeholder.com/300x200';
            }
        } else {
            $foto_ktp = $pengurusProvinsiCabor->profil->foto_ktp;
        }


        $profil->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'alamat' => $request->data['alamat'],
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
        ]);

        $pengurusProvinsiCabor->update([
            'masa_bakti' => $request->data['masa_bakti'],
            'cabor_id' => $request->data['cabor_id'],
            'jabatan' => $request->data['jabatan'],
        ]);

        return to_route('sports-admin')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = PengurusProvinsiCabor::find($id);
        $image_path = public_path() . $image->profil->foto;
        $image_path_ktp = public_path() . $image->profil->foto_ktp;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        if (file_exists($image_path_ktp)) {
            unlink($image_path_ktp);
        }

        PengurusProvinsiCabor::destroy($id);
        Profil::destroy($image->profil_id);

        return to_route('sports-admin')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        $profilImageId = [];
        foreach ($ids as $id) {
            $image = PengurusProvinsiCabor::find($id);
            array_push($profilImageId, $image->profil_id);
            $image_path = public_path() . $image->profil->foto;
            $image_path_ktp = public_path() . $image->profil->foto_ktp;

            if (file_exists($image_path)) {
                unlink($image_path);
            }

            if (file_exists($image_path_ktp)) {
                unlink($image_path_ktp);
            }
        }

        PengurusProvinsiCabor::whereIn('id', $ids)->delete();

        Profil::whereIn('id', $profilImageId)->delete();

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
