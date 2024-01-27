<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Diklat;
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
        $validator = Validator::make($request->all(), [
            'kegiatan' => 'required',
            'peserta_id' => 'required',
            'status_peserta' => 'required',
            'tanggal' => 'required',
            'lokasi' => 'required',
        ]);

        if ($validator->fails()) {
            return to_route('training')->with('error', $validator->errors()->first());
        }

        Diklat::create([
            'kegiatan' => $request->kegiatan,
            'peserta_id' => $request->peserta_id,
            'status_peserta' => $request->status_peserta, // 'ATLET', 'PELATIH', 'WASIT
            'tanggal' => $request->tanggal,
            'durasi' => $request->durasi,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'satuan_durasi' => $request->satuan_durasi,
        ]);

        return to_route('training')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Diklat $diklat)
    {
        $diklat = Diklat::getByRoleCabor()
            ->orderBy('created_at', 'desc')
            ->with('atlet.profil')->get();

        $atlet = Atlet::getByRoleCabor()
            ->with(['profil'])
            ->get();
        $pelatih = Pelatih::getByRoleCabor()
            ->with(['profil'])
            ->get();
        $wasit = Wasit::getByRoleCabor()
            ->with(['profil'])
            ->get();

        foreach ($diklat as $key => $value) {
            if($value->status_peserta === 'ATLET'){
                $value->nama = $atlet->where('id', $value->peserta_id)->first()->profil->nama;
            } else if($value->status_peserta === 'PELATIH'){
                $value->nama = $pelatih->where('id', $value->peserta_id)->first()->profil->nama;
            } else if($value->status_peserta === 'WASIT'){
                $value->nama = $wasit->where('id', $value->peserta_id)->first()->profil->nama;
            }
        }

        return Inertia::render('TrainingCamp', [
            'data' => $diklat,
            'atlet' => $atlet,
            'pelatih' => $pelatih,
            'wasit' => $wasit,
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

        $validator = Validator::make($request->all(), [
            'data.kegiatan' => 'required',
            'data.peserta_id' => 'required',
            'data.status_peserta' => 'required',
            'data.tanggal' => 'required',
            'data.lokasi' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('training')->with('error', $validator->errors()->first());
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
        ]);

        return to_route('training')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Diklat::destroy($id);

        return to_route('training')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Diklat::whereIn('id', $ids)->delete();

        return to_route('training')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('diklat')->delete();

        return to_route('training')->with('success', 'Data berhasil dikosongkan');
    }
}


