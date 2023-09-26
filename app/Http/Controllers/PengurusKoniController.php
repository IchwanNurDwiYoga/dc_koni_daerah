<?php

namespace App\Http\Controllers;

use App\Models\PengurusKoni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            'jabatan' => 'required',
            'foto' => 'required',
            'alamat' => 'required',
            'nomor_hp' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required | date',
            'tempat_lahir' => 'required',
            'foto_ktp' => 'required',
            'nik' => 'required | unique:pengurus_koni,nik',
            'pendidikan' => 'required',
            'jabatan' => 'required'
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
                $destinationPath = public_path('/assets/img/pengurus_koni');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/pengurus_koni' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }

        if ($request->foto_ktp )
        {
            $image = $request->file('foto_ktp');
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pengurus_koni');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = '/assets/img/pengurus_koni' . '/' . $name;
            }
        } else {
            $foto_ktp = 'https://via.placeholder.com/300x200';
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

        return to_route('admin')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $pengurusKoni = PengurusKoni::orderBy('created_at', 'DESC')->get();

        return Inertia::render('Admin', [
            'data' => $pengurusKoni,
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

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.jabatan' => 'required',
            'data.foto' => 'required',
            'data.alamat' => 'required',
            'data.nomor_hp' => 'required',
            'data.jenis_kelamin' => 'required',
            'data.tanggal_lahir' => 'required',
            'data.tempat_lahir' => 'required',
            'data.foto_ktp' => 'required',
            'data.nik' => 'required | unique:pengurus_koni,nik,' . $pengurusKoni->id . ',id',
            'data.pendidikan' => 'required',
            'data.jabatan' => 'required'
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('admin')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $pengurusKoni->foto;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pengurus_koni');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/pengurus_koni' . '/' . $name;
            }
        } else {
            $foto = $pengurusKoni->foto;
        }

        if ($request->data['is_photo_ktp_removed']) {
            $image_path = public_path() . $pengurusKoni->foto_ktp;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto_ktp'];
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/pengurus_koni');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = '/assets/img/pengurus_koni' . '/' . $name;
            }
        } else {
            $foto_ktp = $pengurusKoni->foto_ktp;
        }


        $pengurusKoni->update([
            'nama' => $request->data['nama'],
            'jabatan' => $request->data['jabatan'],
            'foto' => $foto,
            'alamat' => $request->data['alamat'],
            'nomor_hp' => $request->data['nomor_hp'],
            'jenis_kelamin' => $request->data['jenis_kelamin'],
            'tanggal_lahir' => $request->data['tanggal_lahir'],
            'tempat_lahir' => $request->data['tempat_lahir'],
            'foto_ktp' => $foto_ktp,
            'nik' => $request->data['nik'],
            'pendidikan' => $request->data['pendidikan'],
            'jabatan' => $request->data['jabatan']
        ]);


        return to_route('admin')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $image = PengurusKoni::find($id);
        $image_path = public_path() . $image->foto;
        $image_path_ktp = public_path() . $image->foto_ktp;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        if (file_exists($image_path_ktp)) {
            unlink($image_path_ktp);
        }

        PengurusKoni::destroy($id);

        return to_route('admin')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $image = PengurusKoni::find($id);
            $image_path = public_path() . $image->foto;
            $image_path_ktp = public_path() . $image->foto_ktp;

            if (file_exists($image_path)) {
                unlink($image_path);
            }

            if (file_exists($image_path_ktp)) {
                unlink($image_path_ktp);
            }
        }

        PengurusKoni::whereIn('id', $ids)->delete();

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
