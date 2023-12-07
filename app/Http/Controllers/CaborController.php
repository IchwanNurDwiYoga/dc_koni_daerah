<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'alamat' => 'required',
            'kontak' => 'required',
            'nomor_sk' => 'required',
            'tanggal_sk' => 'required | date',
            'masa_bakti' => 'required',
            'foto' => 'required'
        ]);

        if ($validator->fails()) {
            return to_route('sports')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/cabor' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }


        Cabor::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'kontak' => $request->kontak,
            'nomor_sk' => $request->nomor_sk,
            'tanggal_sk' => $request->tanggal_sk,
            'masa_bakti' => $request->masa_bakti,
            'tipe'=> $request->tipe,
            'foto' => $foto
        ]);

        return to_route('sports')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cabor $cabor)
    {
        $cabor = Cabor::orderBy('created_at', 'desc')->get();

        return Inertia::render('Sports', [
            'data' => $cabor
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
    public function update(Request $request, $id)
    {
        $cabor = Cabor::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.alamat' => 'required',
            'data.kontak' => 'required',
            'data.nomor_sk' => 'required',
            'data.tanggal_sk' => 'required | date',
            'data.masa_bakti' => 'required',
            'data.foto' => 'required'
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('sports')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $cabor->foto;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = public_path('/assets/img/cabor');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = '/assets/img/cabor' . '/' . $name;
                }
            }else{
                $foto = 'https://via.placeholder.com/150';
            }
        } else {
            $foto = $cabor->foto;
        }

        $cabor->update([
            'nama' => $request->data['nama'],
            'alamat' => $request->data['alamat'],
            'kontak' => $request->data['kontak'],
            'nomor_sk' => $request->data['nomor_sk'],
            'tanggal_sk' => $request->data['tanggal_sk'],
            'masa_bakti' => $request->data['masa_bakti'],
            'foto' => $foto
        ]);

        return to_route('sports')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $image = Cabor::find($id);
        $image_path = public_path() . $image->foto;


        try {
            Cabor::destroy($id);
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('sports')->with('error', 'Data gagal dihapus karena sedang digunakan');
            }else{
                return to_route('sports')->with('error', 'Ada kesalahan saat menghapus data');
            }
        }

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        return to_route('sports')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $image = Cabor::find($id);
            try {
                Cabor::destroy($id);
            } catch (\Throwable $th) {
                if ($th->getCode() == 23000) {
                    return to_route('sports')->with('error', 'Data terpilih gagal dihapus karena sedang digunakan');
                }else{
                    return to_route('sports')->with('error', 'Ada kesalahan saat menghapus data');
                }
            }

            $image_path = public_path() . $image->foto;

            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        return to_route('sports')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        try {
            DB::table('cabor')->delete();
        } catch (\Throwable $th) {
            if ($th->getCode() == 23000) {
                return to_route('sports')->with('error', 'Data gagal dikosongkan karena sedang digunakan');
            }else{
                return to_route('sports')->with('error', 'Ada kesalahan saat menghapus data');
            }
        }

        $files = glob(public_path('/assets/img/cabor/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('sports')->with('success', 'Data berhasil dikosongkan');
    }
}
