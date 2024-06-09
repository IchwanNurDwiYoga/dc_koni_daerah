<?php

namespace App\Http\Controllers;

use App\Models\Cabor;
use App\Models\Diklat;
use App\Models\Profil;
use App\Models\Wasit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class WasitController extends Controller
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
        if($request->foto !== null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required ',
                'cabor_id' => 'required',
                'fotoFile' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'nama' => 'required ',
                'cabor_id' => 'required'
            ]);
        }
        

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('referee')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/wasit');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = 'wasit' . '/' . $name;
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

        Wasit::create([
            'profil_id' => $profil->id,
            'cabor_id' => $request->cabor_id
        ]);

        return to_route('referee')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Wasit $wasit)
    {
        $wasit = Wasit::getByRoleCabor()
            ->orderBy('created_at', 'DESC')
            ->with('cabor')
            ->with('profil')
            ->with('diklat')
            ->get();

        $cabor= Cabor::getByRoleCabor()
            ->get();

        return Inertia::render('Referee', [
            'data' => $wasit,
            'cabor' => $cabor
        ]);
    }

    Public Function refereeByCabor($id)
    {
        $wasit = Wasit::getByRoleCabor()->where('cabor_id', $id)->with('profil','cabor')->get();

        return response()->json($wasit);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Wasit $wasit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $wasit = Wasit::find($id);
        $profil = Profil::find($wasit->profil_id);
        if($request->data['fotoFile'] !== null){
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.cabor_id' => 'required',
                'data.fotoFile' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.cabor_id' => 'required'
            ]);
        }

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('referee')->with('error', $validator->errors()->first());
        }

        $foto = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $wasit->profil->foto;
            if (file_exists($image_path) && !is_dir($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/wasit');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = 'wasit' . '/' . $name;
                }
            }else{
                $foto = 'https://via.placeholder.com/150';
            }
        } else {
            $foto = $wasit->profil->foto;
        }

        $profil->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
            'nomor_hp' => $request->data['nomor_hp'],
            'alamat' => $request->data['alamat'],
            'email' => $request->data['email'],
            'foto' => $foto,
        ]);

        $wasit->update([
            'cabor_id' => $request->data['cabor_id']
        ]);

        return to_route('referee')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = Wasit::find($id);
        $image_path = public_path() . $image->profil->foto;

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        Wasit::destroy($id);
        Profil::destroy($image->profil_id);

        return to_route('referee')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        $profilImageId = [];
        foreach ($ids as $id) {
            $image = Wasit::find($id);
            array_push($profilImageId, $image->profil_id);
            $image_path = public_path() . $image->profil->foto;

            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        Wasit::whereIn('id', $ids)->delete();

        Profil::whereIn('id', $profilImageId)->delete();

        return to_route('referee')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('wasit')->delete();

        $files = glob(public_path('/assets/img/wasit/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('referee')->with('success', 'Data berhasil dikosongkan');
    }
}
