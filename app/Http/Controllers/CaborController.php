<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\Pelatih;
use App\Models\PengurusProvinsiCabor;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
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
        if($request->file_sk === null){
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'alamat' => 'required',
                'kontak' => 'required',
                'nomor_sk' => 'required',
                'tanggal_sk' => 'required | date',
                'masa_bakti' => 'required',
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'alamat' => 'required',
                'kontak' => 'required',
                'nomor_sk' => 'required',
                'tanggal_sk' => 'required | date',
                'masa_bakti' => 'required',
                'surat_keterangan' => [ 'mimes:pdf', 'max:500']
            ]);
        }
        
        if ($validator->fails()) {
            return to_route('sports')->with('error', $validator->errors()->first());
        }
        
        $nama = $request->nama;
        $masa_bakti = $request->masa_bakti; 

        $foto = '';

        if ($request->foto )
        {
            $image = $request->file('foto');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto = 'cabor' . '/' . $name;
            }
        } else {
            $foto = 'https://via.placeholder.com/150';
        }

        $sk = '';

        if ($request->file_sk )
        {
            $fileSK = $request->file('file_sk');
            foreach ($fileSK as $uploadedFile) {
                $name =  $nama . '-masa-bakti-' . $masa_bakti . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/file_sk');
                $uploadedFile->move($destinationPath, $name);
                $sk = $name;
            }
        }

        Cabor::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'kontak' => $request->kontak,
            'nomor_sk' => $request->nomor_sk,
            'tanggal_sk' => $request->tanggal_sk,
            'masa_bakti' => $request->masa_bakti,
            'tipe'=> $request->tipe,
            'foto' => $foto,
            'file_sk' => $sk
            
        ]);

        return to_route('sports')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cabor $cabor)
    {
        $cabor = Cabor::getByRoleCabor()
        ->orderBy('created_at', 'desc')->get();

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
        // return response()->json($request);
        $cabor = Cabor::find($id);
        $nama = $request->data['nama'];
        $masa_bakti = $request->data['masa_bakti'];

        if ($request->data['is_file_sk_removed']) {
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.alamat' => 'required',
                'data.kontak' => 'required',
                'data.nomor_sk' => 'required',
                'data.tanggal_sk' => 'required | date',
                'data.masa_bakti' => 'required',
                'data.file_sk' => 'required',
                'data.surat_keterangan' => ['mimes:pdf', 'max:500']
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.alamat' => 'required',
                'data.kontak' => 'required',
                'data.nomor_sk' => 'required',
                'data.tanggal_sk' => 'required | date',
                'data.masa_bakti' => 'required',
            ]);
        }
        
        
        $validator->getTranslator()->setLocale('id');
        
        if ($validator->fails()) {
            return to_route('sports')->with('error', $validator->errors()->first());
        }
        
        $foto = '';

        if ($request->data['is_photo_removed']) {
            $image_path = public_path() . $cabor->foto;
            if (file_exists($image_path) && !is_dir($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/cabor');
                $uploadedFile->move($destinationPath, $name);
                $foto = 'cabor' . '/' . $name;
            }
            }else{
                $foto = 'https://via.placeholder.com/150';
            }
        } else {
            $foto = $cabor->foto;
        }

        $file_sk = '';

        if ($request->data['is_file_sk_removed']) {
            $file_path = public_path() . '/file_sk/' . $cabor->file_sk;
            if (file_exists($file_path) && !is_dir($file_path)) {
                @unlink($file_path);
            }
            $file = $request->data['file_sk'];
            if ($file) {
                foreach ($file as $uploadedFile) {
                        $name =  $nama . '-masa-bakti-' . $masa_bakti . '.' . $uploadedFile->getClientOriginalExtension();
                        $destinationPath = public_path('/file_sk');
                        $uploadedFile->move($destinationPath, $name);
                        $file_sk = $name;
                }
            }
        } else {
            $file_sk = $cabor->file_sk;
        }


        $cabor->update([
            'nama' => $request->data['nama'],
            'alamat' => $request->data['alamat'],
            'kontak' => $request->data['kontak'],
            'nomor_sk' => $request->data['nomor_sk'],
            'tanggal_sk' => $request->data['tanggal_sk'],
            'masa_bakti' => $request->data['masa_bakti'],
            'foto' => $foto,
            'file_sk' => $file_sk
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
        $file_path = public_path() . '/file_sk/' . $image->file_sk;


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
        
        if (file_exists($file_path)) {
            @unlink($file_path);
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
            $file_path = public_path() .'/file_sk/'.  $image->file_sk;

            if (file_exists($image_path)) {
                unlink($image_path);
            }
            if (file_exists($file_path)) {
                unlink($file_path);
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
        $files_sk = glob(public_path('/file_sk/*'));
        foreach ($files_sk as $file) {
            if (is_file($file))
                unlink($file);
        }

        return to_route('sports')->with('success', 'Data berhasil dikosongkan');
    }

    Public Function sportsDetail($id)
    {   
        $cabor = Cabor::where('id', $id)->get();
        $atlet = Atlet::where('cabor_id', $id)->where('status_keatletan', 'KONI')->with('profil')->get();
        $pelatih = Pelatih::where('cabor_id', $id)->with('profil')->get();
        $pengurusCabor = PengurusProvinsiCabor::where('cabor_id', $id)->with('profil')->get();
        $prestasi = Prestasi::where('id', $id)
            ->orderBy('created_at', 'desc')
            ->with('cabor', 'event', 'nomor_pertandingan', 'fase', 'pelatih')
            ->get();
        $event = Event::orderBy('created_at', 'desc')->get();
        
        return Inertia::render('SportsDetail', [
            'cabor' => $cabor,
            'atlet' => $atlet,
            'pelatih' => $pelatih,
            'pengurusCabor' => $pengurusCabor,
            'prestasi' => $prestasi
        ]);
    }
    public function downloadFile(Request $request, $file)
    {
        $files_path = public_path() . '/file_sk/' . $file;
        $headers = array(
            'Content-Type: application/pdf',
        );
        if (file_exists($files_path)) {
            return Response::download($files_path, $file, $headers);
        } else if (!file_exists($files_path)) {
            return to_route('sports')->with('error', 'File ' . $file . ' Tidak Ditemukan');
        }
    }
}
