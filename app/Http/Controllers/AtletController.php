<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class AtletController extends Controller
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
            'nik' => 'required | unique:atlet,nik',
            'nomor_kartu_keluarga' => 'required | unique:atlet,nomor_kartu_keluarga',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'status' => 'required',
            'agama' => 'required',
            'pekerjaan' => 'required',
            'tinggi' => 'required',
            'berat' => 'required',
            'kondisi_kesehatan' => 'required',
            'email' => 'required',
            'nomor_hp' => 'required',
            'alamat' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required',
            'pendidikan_terakhir' => 'required',
            'golongan_darah' => 'required',
            'foto' => 'required',
            'foto_ktp' => 'required',
            'cabor_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('athlete')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/atlet');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/atlet' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }

        if ($request->foto_ktp )
        {
            $image = $request->file('foto_ktp');
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/atlet');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = '/assets/img/atlet' . '/' . $name;
            }
        } else {
            $foto_ktp = 'https://via.placeholder.com/300x200';
        }

        Atlet::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'nomor_kartu_keluarga' => $request->nomor_kartu_keluarga,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'status' => $request->status,
            'agama' => $request->agama,
            'pekerjaan' => $request->pekerjaan,
            'tinggi' => $request->tinggi,
            'berat' => $request->berat,
            'kondisi_kesehatan' => $request->kondisi_kesehatan,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'kabupaten' => $request->kabupaten,
            'provinsi' => $request->provinsi,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'golongan_darah' => $request->golongan_darah,
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
            'cabor_id' => $request->cabor_id,
        ]);

        return to_route('athlete')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Atlet $atlet)
    {
        $atlet = Atlet::orderBy('created_at', 'DESC')->with('cabor')->get();
        $cabor = Cabor::all();

        return Inertia::render('Athlete', [

            'data' => $atlet,
            'cabor' => $cabor
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->all();

        $atlet = Atlet::orderBy('created_at', 'DESC')->with('cabor')->where('nama', 'LIKE', '%' . $query['search'] . '%')->get();

        return response()->json([
            'data' => $atlet,
        ]);
    }

    public function showDetail($id)
    {
        $atlet = Atlet::where('id', $id)->with('cabor')->with('prestasi')->with('prestasi.event')->first();
        $event = Event::all();

        return Inertia::render('AthleteDetail', [
            'data' => $atlet,
            'event' => $event
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Atlet $atlet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $atlet = Atlet::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.nik' => 'required | unique:atlet,nik,' . $atlet->id . ',id',
            'data.nomor_kartu_keluarga' => 'required | unique:atlet,nomor_kartu_keluarga,' . $atlet->id . ',id',
            'data.tempat_lahir' => 'required',
            'data.tanggal_lahir' => 'required',
            'data.jenis_kelamin' => 'required',
            'data.status' => 'required',
            'data.agama' => 'required',
            'data.pekerjaan' => 'required',
            'data.tinggi' => 'required',
            'data.berat' => 'required',
            'data.kondisi_kesehatan' => 'required',
            'data.email' => 'required',
            'data.nomor_hp' => 'required',
            'data.alamat' => 'required',
            'data.kabupaten' => 'required',
            'data.provinsi' => 'required',
            'data.pendidikan_terakhir' => 'required',
            'data.golongan_darah' => 'required',
            'data.foto' => 'required',
            'data.foto_ktp' => 'required',
            'data.cabor_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('athlete')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $atlet->foto;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/atlet');
                $uploadedFile->move($destinationPath, $name);
                $foto = '/assets/img/atlet' . '/' . $name;
            }
        } else {
            $foto = $atlet->foto;
        }

        if ($request->data['is_photo_ktp_removed']) {
            $image_path = public_path() . $atlet->foto_ktp;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto_ktp'];
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/assets/img/atlet');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = '/assets/img/atlet' . '/' . $name;
            }
        } else {
            $foto_ktp = $atlet->foto_ktp;
        }


        $atlet->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'nomor_kartu_keluarga' => $request->data['nomor_kartu_keluarga'],
            'tempat_lahir' => $request->data['tempat_lahir'],
            'tanggal_lahir' => $request->data['tanggal_lahir'],
            'jenis_kelamin' => $request->data['jenis_kelamin'],
            'status' => $request->data['status'],
            'agama' => $request->data['agama'],
            'pekerjaan' => $request->data['pekerjaan'],
            'tinggi' => $request->data['tinggi'],
            'berat' => $request->data['berat'],
            'kondisi_kesehatan' => $request->data['kondisi_kesehatan'],
            'email' => $request->data['email'],
            'nomor_hp' => $request->data['nomor_hp'],
            'alamat' => $request->data['alamat'],
            'kabupaten' => $request->data['kabupaten'],
            'provinsi' => $request->data['provinsi'],
            'pendidikan_terakhir' => $request->data['pendidikan_terakhir'],
            'golongan_darah' => $request->data['golongan_darah'],
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
            'cabor_id' => $request->data['cabor_id'],
        ]);


        return to_route('athlete')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = Atlet::find($id);
        $image_path = public_path() . $image->foto;
        $image_path_ktp = public_path() . $image->foto_ktp;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        if (file_exists($image_path_ktp)) {
            unlink($image_path_ktp);
        }

        Atlet::destroy($id);

        return to_route('athlete')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $image = Atlet::find($id);
            $image_path = public_path() . $image->foto;
            $image_path_ktp = public_path() . $image->foto_ktp;

            if (file_exists($image_path)) {
                unlink($image_path);
            }

            if (file_exists($image_path_ktp)) {
                unlink($image_path_ktp);
            }
        }

        Atlet::whereIn('id', $ids)->delete();

        return to_route('athlete')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('atlet')->delete();

        $files = glob(public_path('/assets/img/atlet/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('athlete')->with('success', 'Data berhasil dikosongkan');
    }
}
