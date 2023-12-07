<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class VenueController extends Controller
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
            'sejarah' => 'required',
            'lokasi' => 'required',
            'kapasitas' => 'required',
            'kondisi' => 'required',
            'email' => 'required',
            'alamat' => 'required',
            'nomor_hp' => 'required',
            'foto' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('venue')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/venue');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/venue' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }


        Venue::create([
            'nama' => $request->nama,
            'sejarah' => $request->sejarah,
            'lokasi' => $request->lokasi,
            'kapasitas' => $request->kapasitas,
            'kondisi' => $request->kondisi,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp,
            'foto' => $foto,
        ]);

        return to_route('venue')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Venue $venue)
    {
        $venue = Venue::orderBy('created_at', 'desc')->get();
        return Inertia::render('Venue', [
            'data' => $venue
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venue $venue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $venue = Venue::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.sejarah' => 'required',
            'data.lokasi' => 'required',
            'data.kapasitas' => 'required',
            'data.kondisi' => 'required',
            'data.email' => 'required',
            'data.alamat' => 'required',
            'data.nomor_hp' => 'required',
            'data.foto' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('venue')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $venue->foto;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = public_path('/assets/img/venue');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = '/assets/img/venue' . '/' . $name;
                }
            }else{
                $foto = 'https://via.placeholder.com/150';
            }
        } else {
            $foto = $venue->foto;
        }

        $venue->update([
            'nama' => $request->data['nama'],
            'sejarah' => $request->data['sejarah'],
            'lokasi' => $request->data['lokasi'],
            'kapasitas' => $request->data['kapasitas'],
            'kondisi' => $request->data['kondisi'],
            'email' => $request->data['email'],
            'alamat' => $request->data['alamat'],
            'nomor_hp' => $request->data['nomor_hp'],
            'foto' => $foto,
        ]);

        return to_route('venue')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $image = Venue::find($id);
        $image_path = public_path() . $image->foto;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        Venue::destroy($id);

        return to_route('venue')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $image = Venue::find($id);
            $image_path = public_path() . $image->foto;

            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        Venue::whereIn('id', $ids)->delete();

        return to_route('venue')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('venue')->delete();

        $files = glob(public_path('/assets/img/venue/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('venue')->with('success', 'Data berhasil dikosongkan');
    }
}
