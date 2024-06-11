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
use Throwable;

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
        if($request->fotoFile !== null && $request->foto_ktpFile !== null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'alamat' => 'required',
                'cabor_id' => 'required',
                'fotoFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
                'foto_ktpFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        }else if($request->fotoFile !== null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'alamat' => 'required',
                'cabor_id' => 'required',
                'fotoFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        }else if($request->foto_ktpFile !== null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'alamat' => 'required',
                'cabor_id' => 'required',
                'foto_ktpFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'alamat' => 'required',
                'cabor_id' => 'required',
                ]);
        }
        
            
        $validator->getTranslator()->setLocale('id');
        
        if ($validator->fails()) {
            return to_route('coach')->with('error', $validator->errors()->first());
            }

        $foto = '';
        $foto_ktp = '';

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

        if ($request->foto_ktp) {
            $image = $request->file('foto_ktp');
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/pelatih');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = 'pelatih' . '/' . $name;
            }
        } else {
            $foto_ktp = 'https://via.placeholder.com/300x200';
        }



        $profil = Profil::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'no_kk' => $request->nomor_kartu_keluarga,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'status' => $request->status,
            'agama' => $request->agama,
            'pekerjaan' => $request->pekerjaan,
            'tinggi' => $request->tinggi,
            'berat' => $request->berat,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'kabupaten' => $request->kabupaten,
            'provinsi' => $request->provinsi,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'golongan_darah' => $request->golongan_darah,
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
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
        // $atlet = Atlet::where('pelatih_id', $pelatih->id)->where('cabor_id',)->with('cabor', 'profil')->get();
        $atlet = Atlet::where('pelatih_id', $pelatih->id)->with('cabor', 'profil')->get();
        $atlet2 = Atlet::with('cabor', 'profil');
        $prestasi = Prestasi::where('pelatih_id', $id)->with('event', 'cabor', 'nomor_pertandingan', 'fase')->get();
        $cabor = Cabor::getByRoleCabor()->get();

        foreach($prestasi as $key){
            $key->athletes = Atlet::whereIn('id', $key->atlet_id)->with('profil', 'cabor')->get();
        }

        
        $diklat = Diklat::where('peserta_id', $id)->where('status_peserta', 'PELATIH')->get();
        return Inertia::render('CoachDetail', [
            'data' => $pelatih,
            'atlet' => $atlet,
            'diklat' => $diklat,
            'prestasi' => $prestasi,
            'atlet2' => $atlet2,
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

    public function updateStatus(Request $request, $id)
    {
        $pelatih = Pelatih::find($id);
        $pelatih->update([
            'is_aktif' => $request->data['is_aktif'],
        ]);

        return to_route('coach')->with('success', 'Status Pelatih diubah');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pelatih = Pelatih::find($id);
        $profil = Profil::find($pelatih->profil_id);
        if($request->data['fotoFile'] !== null && $request->data['foto_ktpFile'] !== null){
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.alamat' => 'required',
                'data.cabor_id' => 'required',
                'data.fotoFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
                'data.foto_ktpFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        }else if($request->data['fotoFile'] !== null){
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.alamat' => 'required',
                'data.cabor_id' => 'required',
                'data.fotoFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        }else if($request->data['foto_ktpFile'] !== null){
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.alamat' => 'required',
                'data.cabor_id' => 'required',
                'data.foto_ktpFile'=>['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.alamat' => 'required',
                'data.cabor_id' => 'required',
            ]);
        }
        $validator->getTranslator()->setLocale('id');
        
        if ($validator->fails()) {
            return to_route('coach')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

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

        if ($request->data['is_photo_ktp_removed']) {
            $image_path = public_path() . $pelatih->profil->foto_ktp;
            if (file_exists($image_path) && !is_dir($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto_ktp'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/pelatih');
                    $uploadedFile->move($destinationPath, $name);
                    $foto_ktp = 'pelatih' . '/' . $name;
                }
            } else {
                $foto_ktp = 'https://via.placeholder.com/300x200';
            }
        } else {
            $foto_ktp = $pelatih->profil->foto_ktp;
        }

        $profil->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'no_kk' => $request->data['no_kk'],
            'tempat_lahir' => $request->data['tempat_lahir'],
            'tanggal_lahir' => $request->data['tanggal_lahir'],
            'jenis_kelamin' => $request->data['jenis_kelamin'],
            'status' => $request->data['status'],
            'agama' => $request->data['agama'],
            'pekerjaan' => $request->data['pekerjaan'],
            'tinggi' => $request->data['tinggi'],
            'berat' => $request->data['berat'],
            'email' => $request->data['email'],
            'nomor_hp' => $request->data['nomor_hp'],
            'alamat' => $request->data['alamat'],
            'kabupaten' => $request->data['kabupaten'],
            'provinsi' => $request->data['provinsi'],
            'pendidikan_terakhir' => $request->data['pendidikan_terakhir'],
            'golongan_darah' => $request->data['golongan_darah'],
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
        ]);

        $pelatih->update([
            'cabor_id' => $request->data['cabor_id'],
        ]);

        return redirect('/coach/detail/'.$id)->with('success', 'Data berhasil diubah');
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

    public function getAtlet($caborId)
    {
        $atlet = Atlet::getByRoleCabor()
            ->with('profil')->get();

        return response()->json($atlet);
    }

    public function getAtletAwarded($atlet_id)
    {
        $atlet = Atlet::where('id', $atlet_id)->with('profil')->get();
        return response()->json($atlet);
    }

    
}
