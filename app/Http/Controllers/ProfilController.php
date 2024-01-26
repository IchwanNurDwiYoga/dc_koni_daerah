<?php
namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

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
            'jabatan' => $request->jabatan,
            'no_kk' => $request->no_kk,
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
            'foto' => $request->foto,
            'foto_ktp' => $request->foto_ktp,
        ]);

        return to_route('profile')->with('success', 'Profil berhasil ditambahkan');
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

        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('profile')->with('error', $validator->errors()->first());
        }

        $profil->update([

        ]);

        return to_route('profile')->with('success', 'Profil berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Profil::destroy($id);

        return to_route('profile')->with('success', 'Profil berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Profil::whereIn('id', $ids)->delete();

        return to_route('profile')->with('success', 'Profil berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('profil')->delete();

        return to_route('profile')->with(['success' => "Semua Profil berhasil dihapus"]);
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
}
