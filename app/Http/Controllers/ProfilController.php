<?php
namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ProfilController extends Controller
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
            'nik' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('profile')->with('error', $validator->errors()->first());
        }

        Profil::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'gelar_depan' => $request->gelar_depan,
            'gelar_belakang' => $request->gelar_belakang,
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
            'foto' => $request->foto,
            'foto_ktp' => $request->foto_ktp,
            'no_bpjs_kesehatan' => $request->nomor_bpjs_kes,
            'no_bpjs_ketenagakerjaan' => $request->nomor_bpjs_naker,
            'ukuran_baju' => $request->ukuran_baju,
            'ukuran_sepatu' => $request->ukuran_sepatu,
            'ukuran_training_spek' => $request->ukuran_training_spek,
            'alamat_domisili' => $request->alamat_domisili
        ]);

        return to_route('profile.show')->with('success', 'Profil berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Profil $profile)
    {
        $profiles = Profil::orderBy('created_at', 'DESC')->get();
        return Inertia::render('Profile', [
            'data' => $profiles,
        ]);
    }

    public function showById($id)
    {

        try {
            $profile = Profil::find($id);
        } catch (\Throwable $th) {
            return to_route('home')->with('error', 'Profil gagal ditemukan');
        }

        if (!$profile) {
            return to_route('home')->with('error', 'Profil gagal ditemukan');
        }

        if($id != auth()->user()->profil_id ){
            if(auth()->user()->hasRole('manager') || auth()->user()->email == 'admin@koniriau.org'){
                $user = User::where('profil_id', $profile->id)->get();
                return response()->json($user);
                return Inertia::render('ProfileDetail', [
                    'data' => $profile,
                    'user' => $user
                ]);
            }
            return to_route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        $userData = User::where('profil_id', $profile->id)->first();

        return Inertia::render('ProfileDetail', [
            'data' => $profile,
            'userData' => $userData

        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profil $profil)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $profil = Profil::find($id);

        $validator = Validator::make($request->all(), [
            'data.nama' => 'required',
            'data.nik' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('profile.show')->with('error', $validator->errors()->first());
        }

        $profil->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'gelar_depan' => $request->data['gelar_depan'],
            'gelar_belakang' => $request->data['gelar_belakang'],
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
            'foto' => $request->data['foto'],
            'foto_ktp' => $request->data['foto_ktp'],
        ]);

        return to_route('profile.show')->with('success', 'Profil berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            Profil::destroy($id);
        } catch (\Throwable $th) {
            return to_route('profile.show')->with('error', 'Profil gagal dihapus, periksa apa ada data yang terkait');
        }

        return to_route('profile.show')->with('success', 'Profil berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Profil::whereIn('id', $ids)->delete();

        return to_route('profile.show')->with('success', 'Profil berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('profil')->delete();

        return to_route('profile.show')->with(['success' => "Semua Profil berhasil dihapus"]);
    }

    public function asyncSearch(Request $request): \Illuminate\Http\JsonResponse
    {
        $keyword = $request->input('query');
        $profil = Profil::query()
            ->select(['nama', 'id', 'email'])
            ->where('nama', 'like', '%'.$keyword.'%')
            ->limit(25)
            ->orderBy('nama')
            ->get()
            ->toArray();
        $data = [];
        if(!empty($profil)){
            $data = $profil;
        }
        return response()->json($data);
    }

    Public Function updatePasswordByUser(Request $request, $id)
    {
        $user = User::find($request->data['id']);
        $profil = Profil::query()
            ->where('id', $user->profil_id)
            ->first();

        if(is_null($profil)){
            return to_route('users')->with('error', 'Profil tidak ditemukan');
        }
        if (isset($request->data['password'])) {
            $user->update([
                'name' => $profil->nama,
                'email' => $request->data['email'],
                'password' => $request->data['password']
            ]);
            return redirect('/profile/'.$request->data['profil_id'])->with('success', 'Password User berhasil diubah');
        }else{
            $user->update([
                'name' => $profil->nama,
                'email' => $request->data['email'],
            ]);
        }
        return redirect('/profile/'.$request->data['profil_id'])->with('success', 'Email User berhasil diubah');
    }
}
