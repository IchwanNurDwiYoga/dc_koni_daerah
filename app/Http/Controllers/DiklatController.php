<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Diklat;
use App\Models\LokasiLatihan;
use App\Models\Pelatih;
use App\Models\Sarpras;
use App\Models\Wasit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class DiklatController extends Controller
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
        if($request->foto === null){
            $validator = Validator::make($request->all(), [
                'kegiatan' => 'required',
                'peserta_id' => 'required',
                'status_peserta' => 'required',
                'tanggal' => 'required',
                'lokasi' => 'required',
                'cabor' => 'required'
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'kegiatan' => 'required',
                'peserta_id' => 'required',
                'status_peserta' => 'required',
                'tanggal' => 'required',
                'lokasi' => 'required',
                'foto' => 'required',
                'fotoFile' => ['mimes:jpg,jpeg,svg,png,gif', 'max:1024'],
                'cabor' => 'required'
            ]);
        }
        
        
        if ($validator->fails()) {
            return to_route('training')->with('error', $validator->errors()->first());
        }
        
        $bukti='';
        if($request->foto){
            $file = $request->file('foto');
            foreach($file as $uploadedFile){
                $name = time().'.'.$uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/diklat/');
                $uploadedFile->move($destinationPath, $name);
                $bukti = $name;
            }
        }
        $buktiSertifikat = 'diklat/'.$bukti;

        if($request->lokasi === 'baru'){
            $lokasi_latihan = LokasiLatihan::create(['lokasi'=>$request->lokasi_baru]);
            
            Diklat::create([
                'kegiatan' => $request->kegiatan,
                'peserta_id' => $request->peserta_id,
                'cabor_id' => $request->cabor,
                'status_peserta' => $request->status_peserta, // 'ATLET', 'PELATIH', 'WASIT
                'tanggal' => $request->tanggal,
                'durasi' => $request->durasi,
                'lokasi' => $lokasi_latihan->lokasi,
                'keterangan' => $request->keterangan,
                'satuan_durasi' => $request->satuan_durasi,
                'bukti_sertifikat' => $buktiSertifikat
            ]);
            
            return to_route('training')->with('success', 'Data berhasil ditambahkan');
        }
        
        Diklat::create([
            'kegiatan' => $request->kegiatan,
            'peserta_id' => $request->peserta_id,
            'cabor_id' => $request->cabor,
            'status_peserta' => $request->status_peserta, // 'ATLET', 'PELATIH', 'WASIT
            'tanggal' => $request->tanggal,
            'durasi' => $request->durasi,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'satuan_durasi' => $request->satuan_durasi,
            'bukti_sertifikat' => $buktiSertifikat
        ]);
        return to_route('training')->with('success', 'Data berhasil ditambahkan');
    }

    public function storeTrainingAtlet(Request $request)
    {
        if($request->foto === null){
            $validator = Validator::make($request->all(), [
                'kegiatan' => 'required',
                'peserta_id' => 'required',
                'status_peserta' => 'required',
                'tanggal' => 'required',
                'lokasi' => 'required',
                'cabor' => 'required'
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'kegiatan' => 'required',
                'peserta_id' => 'required',
                'status_peserta' => 'required',
                'tanggal' => 'required',
                'lokasi' => 'required',
                'foto' => 'required',
                'fotoFile' => ['mimes:jpg,jpeg,svg,png,gif', 'max:1024'],
                'cabor' => 'required'
            ]);
        }
        
        
        if ($validator->fails()) {
            return redirect('athlete/detail/'.$request->peserta_id)->with('error', $validator->errors()->first());
        }
        
        $bukti='';
        $buktiSertifikat = '';
        if($request->foto !== null){
            $file = $request->file('foto');
            foreach($file as $uploadedFile){
                $name = time().'.'.$uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/diklat/');
                $uploadedFile->move($destinationPath, $name);
                $bukti = $name;
            }
            $buktiSertifikat = 'diklat/'.$bukti;
        }else{
            $buktiSertifikat = null;
        }

        if($request->lokasi === 'baru'){
            $lokasi_latihan = LokasiLatihan::create(['lokasi'=>$request->lokasi_baru]);
            
            Diklat::create([
                'kegiatan' => $request->kegiatan,
                'peserta_id' => $request->peserta_id,
                'cabor_id' => $request->cabor,
                'status_peserta' => $request->status_peserta, // 'ATLET', 'PELATIH', 'WASIT
                'tanggal' => $request->tanggal,
                'durasi' => $request->durasi,
                'lokasi' => $lokasi_latihan->lokasi,
                'keterangan' => $request->keterangan,
                'satuan_durasi' => $request->satuan_durasi,
                'bukti_sertifikat' => $buktiSertifikat
            ]);
            
            return redirect('athlete/detail/'.$request->peserta_id)->with('success', 'Data berhasil ditambahkan');
        }
        
        Diklat::create([
            'kegiatan' => $request->kegiatan,
            'peserta_id' => $request->peserta_id,
            'cabor_id' => $request->cabor,
            'status_peserta' => $request->status_peserta, // 'ATLET', 'PELATIH', 'WASIT
            'tanggal' => $request->tanggal,
            'durasi' => $request->durasi,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'satuan_durasi' => $request->satuan_durasi,
            'bukti_sertifikat' => $buktiSertifikat
        ]);
        return redirect('athlete/detail/'.$request->peserta_id)->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Diklat $diklat)
    {
        $diklat = Diklat::getByRoleCabor()
            ->orderBy('created_at', 'desc')
            ->with('cabor')
            ->get();
        $cabor = Cabor::getByRoleCabor()->get();
        $atlet = Atlet::getByRoleCabor()
            ->with(['profil'])
            ->get();
        $pelatih = Pelatih::getByRoleCabor()
            ->with(['profil'])
            ->get();
        $wasit = Wasit::getByRoleCabor()
            ->with(['profil'])
            ->get();
        $lokasi_latihan = LokasiLatihan::orderBy('lokasi')->get();
        foreach ($diklat as $key => $value) {
            if($value->status_peserta === 'ATLET'){
                $value->nama = $atlet->where('id', $value->peserta_id)->first()->profil->nama;
            } else if($value->status_peserta === 'PELATIH'){
                $value->nama = $pelatih->where('id', $value->peserta_id)->first()->profil->nama;
            } else if($value->status_peserta === 'WASIT'){
                $value->nama = $wasit->where('id', $value->peserta_id)->first()->profil->nama;
            }
        }

        // return response()->json($diklat);
        return Inertia::render('TrainingCamp', [
            'data' => $diklat,
            'cabor' => $cabor,
            'atlet' => $atlet,
            'pelatih' => $pelatih,
            'wasit' => $wasit,
            'lokasiLatihan'=>$lokasi_latihan
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sarpras $sarpras)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $diklat = Diklat::find($id);
        if($request->data['is_photo_removed']){
            $validator = Validator::make($request->all(), [
                'data.kegiatan' => 'required',
                'data.peserta_id' => 'required',
                'data.status_peserta' => 'required',
                'data.tanggal' => 'required',
                'data.lokasi' => 'required',
                'data.bukti_sertifikat' => 'required',
                'data.file_bukti_sertifikat' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'data.kegiatan' => 'required',
                'data.peserta_id' => 'required',
                'data.status_peserta' => 'required',
                'data.tanggal' => 'required',
                'data.lokasi' => 'required',

            ]);
        }
        
        $validator->getTranslator()->setLocale('id');
        
        if ($validator->fails()) {
            return to_route('training')->with('error', $validator->errors()->first());
        }
        
        $bukti_sertifikat = '';
        if($request->data['is_photo_removed']){
            $file_path = public_path().'/'.$diklat->bukti_sertifikat;
            if(file_exists($file_path)){
                @unlink($file_path);
            }
            $file = $request->data['bukti_sertifikat'];
            $data = [];
            foreach($file as $uploadedFile){
                array_push($data, $uploadedFile);
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/diklat/');
                $uploadedFile->move($destinationPath, $name);
                $bukti_sertifikat = 'diklat/'.$name;
            }
        }else{
            $bukti_sertifikat = $diklat->bukti_sertifikat;
        }

        if($request->data['lokasi'] === 'baru'){
            $lokasi = LokasiLatihan::create(['lokasi'=>$request->data['lokasi_baru']]);
            $diklat->update([
                'kegiatan' => $request->data['kegiatan'],
                'peserta_id' => $request->data['peserta_id'],
                'status_peserta' => $request->data['status_peserta'], // 'ATLET', 'PELATIH', 'WASIT
                'tanggal' => $request->data['tanggal'],
                'durasi' => $request->data['durasi'],
                'lokasi' => $lokasi->lokasi,
                'keterangan' => $request->data['keterangan'],
                'satuan_durasi' => $request->data['satuan_durasi'],
                'bukti_sertifikat' => $bukti_sertifikat
            ]);
    
            return to_route('training')->with('success', 'Data berhasil diubah');
        }
        $diklat->update([
            'kegiatan' => $request->data['kegiatan'],
            'peserta_id' => $request->data['peserta_id'],
            'status_peserta' => $request->data['status_peserta'], // 'ATLET', 'PELATIH', 'WASIT
            'tanggal' => $request->data['tanggal'],
            'durasi' => $request->data['durasi'],
            'lokasi' => $request->data['lokasi'],
            'keterangan' => $request->data['keterangan'],
            'satuan_durasi' => $request->data['satuan_durasi'],
            'bukti_sertifikat' => $bukti_sertifikat
        ]);

        return to_route('training')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $file = Diklat::find($id);
        $file_path = public_path().'/'.$file->bukti_sertifikat;
        // return response()->json($file_path);
        Diklat::destroy($id);
        if(file_exists($file_path)){
            @unlink($file_path);
        }

        return to_route('training')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        $fileBukti = [];
        foreach($ids as $id){
            $file = Diklat::find($id);
            array_push($fileBukti, $file->id);
            $file_path = public_path().'/'.$file->bukti_sertifikat;
        }

        if(file_exists($file_path)){
            @unlink($file_path);
        }

        Diklat::whereIn('id', $ids)->delete();

        return to_route('training')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('diklat')->delete();
        $files = glob(public_path('/diklat/*'));
        foreach($files as $file){
            if(is_file($file))
            @unlink($file);
        }

        return to_route('training')->with('success', 'Data berhasil dikosongkan');
    }
}


