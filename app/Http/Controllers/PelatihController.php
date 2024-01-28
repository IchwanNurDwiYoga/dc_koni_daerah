<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Diklat;
use App\Models\Pelatih;
use App\Models\Prestasi;
use App\Models\Profil;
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
            'nik' => 'required | unique:profil,nik',
            'email' => 'required | unique:profil,email',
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
                $destinationPath = storage_path('app/public/pelatih');
                $uploadedFile->move($destinationPath, $name);
                $foto = 'pelatih' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }


        $profil = Profil::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'foto' => $foto,
        ]);

        Pelatih::create([
            'profil_id' => $profil->id,
            'cabor_id' => $request->cabor_id
        ]);

        return to_route('coach')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelatih $pelatih)
    {
        $pelatih = Pelatih::getByRoleCabor()
            ->orderBy('created_at', 'DESC')
            ->with('profil')
            ->with('cabor')
            ->with('diklat')
            ->get();

        $cabor = Cabor::getByRoleCabor()
            ->get();

        return Inertia::render('Coach', [
            'data' => $pelatih,
            'cabor' => $cabor
        ]);
    }

    Public Function showDetail($id)
    {
        $pelatih = Pelatih::where('id', $id)->with('cabor')->with('profil')->first();
        $id = intval($id);
        $prestasi = Prestasi::where('pelatih_id', $id)->get();
        $atlet = Atlet::where('pelatih_id', $pelatih->id)->where('cabor_id',)->with('cabor', 'profil')->get();
        $diklat = Diklat::where('peserta_id', $id)->where('status_peserta', 'PELATIH')->get();
        return Inertia::render('CoachDetail', [
            'data' => $pelatih,
            'atlet' => $atlet,
            'diklat' => $diklat,
            'prestasi' => $prestasi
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
        $profil = Profil::find($pelatih->profil_id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
            'data.email' => 'required | unique:profil,email,' . $profil->id . ',id',
            'data.cabor_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('coach')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $pelatih->profil->foto;
            if (file_exists($image_path) && !is_dir($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/pelatih');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = 'pelatih' . '/' . $name;
                }
            }else{
                $foto = 'https://via.placeholder.com/150';
            }
        } else {
            $foto = $pelatih->profil->foto;
        }

        $profil->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'nomor_hp' => $request->data['nomor_hp'],
            'alamat' => $request->data['alamat'],
            'email' => $request->data['email'],
            'foto' => $foto,
        ]);

        $pelatih->update([
            'cabor_id' => $request->data['cabor_id'],
        ]);

        return to_route('coach')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = Pelatih::find($id);
        $image_path = public_path() . $image->profil->foto;

        if (file_exists($image_path)) {
            unlink($image_path);
        }


        Pelatih::destroy($id);
        Profil::destroy($image->profil_id);

        return to_route('coach')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        $profilImageId = [];
        foreach ($ids as $id) {
            $image = Pelatih::find($id);
            array_push($profilImageId, $image->profil_id);
            $image_path = public_path() . $image->profil->foto;

            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        Pelatih::whereIn('id', $ids)->delete();

        Profil::whereIn('id', $profilImageId)->delete();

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
