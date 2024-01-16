<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\PengurusKoni;
use App\Models\Profil;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'nik' => 'required | unique:profil,nik',
            'jabatan_id' => 'required',
            'unit_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('admin')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/pengurus_koni');
                $uploadedFile->move($destinationPath, $name);
                $foto = 'pengurus_koni' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }

        if ($request->foto_ktp )
        {
            $image = $request->file('foto_ktp');
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/pengurus_koni');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = 'pengurus_koni' . '/' . $name;
            }
        } else {
            $foto_ktp = 'https://via.placeholder.com/300x200';
        }

        $profil = Profil::create([
            'nama' => $request->nama,
            'gelar_depan' => $request->gelar_depan,
            'gelar_belakang' => $request->gelar_belakang,
            'nik' => $request->nik,
            'alamat' => $request->alamat == '' ? '-' : $request->alamat,
            'nomor_hp' => $request->nomor_hp == '' ? '-' : $request->nomor_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir == '' ? '-' : $request->tempat_lahir,
            'pendidikan_terakhir' => $request->pendidikan == '' ? '-' : $request->pendidikan,
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
        ]);

        PengurusKoni::create([
            'profil_id' => $profil->id,
            'unit_id' => $request->unit_id,
            'jabatan_id' => $request->jabatan_id,
        ]);

        return to_route('admin')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $pengurusKoni = PengurusKoni::orderBy('created_at', 'DESC')->with('profil', 'jabatan', 'unit')->get();
        $jabatan = Jabatan::all();
        $unit = Unit::all();

        return Inertia::render('Admin', [
            'data' => $pengurusKoni,
            'jabatan' => $jabatan,
            'unit' => $unit,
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
    public function update(Request $request, $id)
    {
        $pengurusKoni = PengurusKoni::find($id);
        $profil = Profil::find($pengurusKoni->profil_id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
            'data.jabatan_id' => 'required',
            'data.unit_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('admin')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $pengurusKoni->profil->foto;
            if (file_exists($image_path && !is_dir($image_path))) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/pengurus_koni');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = 'pengurus_koni' . '/' . $name;
                }
            }else{
                $foto = 'https://via.placeholder.com/150';
            }
        } else {
            $foto = $pengurusKoni->profil->foto;
        }

        if ($request->data['is_photo_ktp_removed']) {
            $image_path = public_path() . $pengurusKoni->profil->foto_ktp;
            if (file_exists($image_path && !is_dir($image_path))) {
                unlink($image_path);
            }
            $image = $request->data['foto_ktp'];
                if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/pengurus_koni');
                    $uploadedFile->move($destinationPath, $name);
                    $foto_ktp = 'pengurus_koni' . '/' . $name;
                }
            }else{
                $foto_ktp = 'https://via.placeholder.com/300x200';
            }
        } else {
            $foto_ktp = $pengurusKoni->profil->foto_ktp;
        }

        $profil->update([
            'nama' => $request->data['nama'],
            'gelar_depan' => $request->data['gelar_depan'],
            'gelar_belakang' => $request->data['gelar_belakang'],
            'foto' => $foto,
            'alamat' => $request->data['alamat'],
            'nomor_hp' => $request->data['nomor_hp'],
            'jenis_kelamin' => $request->data['jenis_kelamin'],
            'tanggal_lahir' => $request->data['tanggal_lahir'],
            'tempat_lahir' => $request->data['tempat_lahir'],
            'foto_ktp' => $foto_ktp,
            'nik' => $request->data['nik'],
            'pendidikan_terakhir' => $request->data['pendidikan_terakhir'],
        ]);

        $pengurusKoni->update([
            'unit_id' => $request->data['unit_id'],
            'jabatan_id' => $request->data['jabatan_id'],
        ]);

        return to_route('admin')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = PengurusKoni::find($id);
        $image_path = public_path() . $image->profil->foto;
        $image_path_ktp = public_path() . $image->profil->foto_ktp;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        if (file_exists($image_path_ktp)) {
            unlink($image_path_ktp);
        }

        PengurusKoni::destroy($id);
        Profil::destroy($image->profil_id);

        return to_route('admin')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        $profilImageId = [];
        foreach ($ids as $id) {
            $image = PengurusKoni::find($id);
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

        PengurusKoni::whereIn('id', $ids)->delete();

        Profil::whereIn('id', $profilImageId)->delete();

        return to_route('admin')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        PengurusKoni::truncate();

        $files = glob(public_path('/assets/img/pengurus_koni/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('admin')->with('success', 'Data berhasil dikosongkan');
    }
}
