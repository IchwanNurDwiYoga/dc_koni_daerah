<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\FasePertandingan;
use App\Models\JenisEvent;
use App\Models\NomorPertandingan;
use App\Models\Pelatih;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PrestasiController extends Controller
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
        if($request->fileBuktiPrestasi === null && $request->fileHasilPertandingan === null){
            $validator = Validator::make($request->all(), [
                'atlet_id' => 'required',
                'pelatih_id' => 'required',
                'cabor' => 'required',
                'event' => 'required',
                'nomor_pertandingan' => 'required',
                'fase' => 'required',
            ]);
        }else if($request->fileBuktiPrestasi === null && $request->fileHasilPertandingan !== null){
            $validator = Validator::make($request->all(), [
                'atlet_id' => 'required',
                'pelatih_id' => 'required',
                'cabor' => 'required',
                'event' => 'required',
                'nomor_pertandingan' => 'required',
                'fase' => 'required',
                'fotoHasilPertandingan' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        }else if($request->fileBuktiPrestasi !== null && $request->fileHasilPertandingan === null){
            $validator = Validator::make($request->all(), [
                'atlet_id' => 'required',
                'pelatih_id' => 'required',
                'cabor' => 'required',
                'event' => 'required',
                'nomor_pertandingan' => 'required',
                'fase' => 'required',
                'fotoBuktiPrestasi' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'atlet_id' => 'required',
                'pelatih_id' => 'required',
                'cabor' => 'required',
                'event' => 'required',
                'nomor_pertandingan' => 'required',
                'fase' => 'required',
                'fotoBuktiPrestasi' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
                'fotoHasilPertandingan' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        }
        
        if ($validator->fails()) {
            return to_route('achievement')->with('error', $validator->errors()->first());
        }

        $fileBuktiPrestasi = '';
        if($request->fileBuktiPrestasi){
            $fBP = $request->file('fileBuktiPrestasi');
            foreach ($fBP as $uploadedFile) {
                $name = $request->event.'_' .time(). '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/file_bukti_prestasi');
                $uploadedFile->move($destinationPath, $name);
                $fileBuktiPrestasi = 'file_bukti_prestasi/'.$name;
            }
        }

        $fileHasilPertandingan = '';
        if($request->fileHasilPertandingan){
            $fHP = $request->file('fileHasilPertandingan');
            foreach ($fHP as $uploadedFile) {
                $name = $request->event.'_' .time(). '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/file_hasil_pertandingan');
                $uploadedFile->move($destinationPath, $name);
                $fileHasilPertandingan = 'file_hasil_pertandingan/'.$name;
            }
        }

        if($request->event === 'eventbaru'){
            $event = Event::create([
                'nama' => $request->nama_event_baru,
                'jenis' => $request->jenis_event,
                'lokasi' => $request->lokasi,
                'tahun' => $request->tahun
            ]);

            $nomor_pertandingan = NomorPertandingan::create([
                'event_id' => $event->id,
                'cabor_id' => $request->cabor,
                'nomor' => $request->nomor_pertandingan_baru,
                'gender' => $request->gender,
            ]);

            Prestasi::create([
                'atlet_id' => array_map('intval', $request->atlet_id),
                'pelatih_id' => $request->pelatih_id,
                'event_id' => $event->id,
                'nomor_pertandingan_id' => $nomor_pertandingan->id,
                'medali' => $request->medali,
                'cabor_id' => $request->cabor,
                'fase_id' => $request->fase,
                'peringkat_atlet' => $request->peringkatAtlet,
                'peringkat_lawan' => $request->peringkatLawan,
                'capaian_atlet' => $request->capaianAtlet,
                'capaianl_lawan' => $request->capaianLawan,
                'satuan' => $request->satuan,
                'bukti_prestasi'=> $fileBuktiPrestasi,
                'hasil_pertandingan'=> $fileHasilPertandingan
            ]);
            return to_route('achievement')->with('success', 'Prestasi berhasil ditambahkan');
        }

        if($request->nomor_pertandingan === 'Tidak Ada'){
            $nomor_pertandingan = NomorPertandingan::create([
                'event_id' => $request->event,
                'cabor_id' => $request->cabor,
                'nomor' => $request->nomor_pertandingan_baru,
                'gender' => $request->gender
            ]);

            Prestasi::create([
                'atlet_id' => array_map('intval', $request->atlet_id),
                'pelatih_id' => $request->pelatih_id,
                'event_id' => $request->event,
                'nomor_pertandingan_id' => $nomor_pertandingan->id,
                'medali' => $request->medali,
                'cabor_id' => $request->cabor,
                'fase_id' => $request->fase,
                'peringkat_atlet' => $request->peringkatAtlet,
                'peringkat_lawan' => $request->peringkatLawan,
                'capaian_atlet' => $request->capaianAtlet,
                'capaianl_lawan' => $request->capaianLawan,
                'satuan' => $request->satuan,
                'bukti_prestasi'=> $fileBuktiPrestasi,
                'hasil_pertandingan'=> $fileHasilPertandingan
            ]);
            return to_route('achievement')->with('success', 'Prestasi berhasil ditambahkan');
        }
        Prestasi::create([
            'atlet_id' => array_map('intval', $request->atlet_id),
            'pelatih_id' => $request->pelatih_id,
            'event_id' => $request->event,
            'nomor_pertandingan_id' => $request->nomor_pertandingan,
            'medali' => $request->medali,
            'cabor_id' => $request->cabor,
            'fase_id' => $request->fase,
            'peringkat_atlet' => $request->peringkatAtlet,
            'peringkat_lawan' => $request->peringkatLawan,
            'capaian_atlet' => $request->capaianAtlet,
            'capaianl_lawan' => $request->capaianLawan,
            'satuan' => $request->satuan,
            'bukti_prestasi' => $fileBuktiPrestasi,
            'hasil_pertandingan' => $fileHasilPertandingan
        ]);

        return to_route('achievement')->with('success', 'Prestasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestasi $prestasi)
    {
        $prestasi = Prestasi::getByRoleCabor()
            ->orderBy('created_at', 'desc')
            ->with('cabor', 'event', 'nomor_pertandingan', 'fase', 'pelatih')
            ->get();
        
        // return response()->json($prestasi);

        $event = Event::orderBy('nama')->get();
        $cabor = Cabor::getByRoleCabor()
            ->orderBy('nama')
            ->get();
        $jenis_event = JenisEvent::all();

        $nomorPertandingan = NomorPertandingan::getByRoleCabor()
            ->orderBy('created_at', 'desc')->get();

        $fase = FasePertandingan::orderBy('created_at', 'desc')->get();

        return Inertia::render('Achievement', [
            'data' => $prestasi,
            'event' => $event,
            'cabor' => $cabor,
            'nomorPertandingans' => $nomorPertandingan,
            'fase' => $fase,
            'jenis_event'=>$jenis_event
        ]);
    }

    public function getNomorPertandingan($eventId, $caborId)
    {
        $nomorPertandingan = NomorPertandingan::where('event_id', $eventId)->where('cabor_id', $caborId)->get();

        return response()->json($nomorPertandingan);
    }

    public function getAtlet($coachId)
    {
        $atlet = Atlet::getByRoleCabor()
        ->where('pelatih_id', $coachId)
        ->with('profil')
        ->get();

        return response()->json($atlet);
    }

    Public Function getAtletByCabor($caborId)
    {
        $atlet = Atlet::getByRoleCabor()
        ->where('cabor_id', $caborId)
        ->where('status_keatletan', 'KONI')
        ->with('profil')
        ->get();

        return response()->json($atlet);
    }

    public function getAtletAwarded($atlet_id)
    {
        $atlet = Atlet::where('id', $atlet_id)->with('profil')->get();
        return response()->json($atlet);
    }

    public function getCoach($caborId)
    {
        $pelatih = Pelatih::getByRoleCabor()
            ->with('profil')->where('cabor_id', $caborId)->get();

        return response()->json($pelatih);
    }

    Public Function getCoachAwarded($id)
    {
        $pelatih = Pelatih::where('id', $id)->with('profil')->get();
        return response()->json($pelatih);
    }

    public function verify(Request $request)
    {
        $prestasi = Prestasi::find($request->id);

        $prestasi->update([
            'is_verified' => $request->data['is_verified'],
        ]);

        return to_route('achievement')->with('success', 'Prestasi berhasil diverifikasi');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestasi $prestasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $prestasi = Prestasi::find($id);

        $validator = Validator::make($request->all(), [
            'data.emas' => 'required ',
            'data.perak' => 'required',
            'data.perunggu' => 'required',
            'data.atlet_id' => 'required',
            'data.event_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('achievement')->with('error', $validator->errors()->first());
        }

        $prestasi->update([
            'emas' => $request->data['emas'],
            'perak' => $request->data['perak'],
            'perunggu' => $request->data['perunggu'],
            'atlet_id' => $request->data['atlet_id'],
            'event_id' => $request->data['event_id'],
        ]);

        return to_route('achievement')->with('success', 'Prestasi berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $file = Prestasi::find($id);
        $file_bukti_prestasi = public_path() . '/file_bukti_prestasi/' . $file->bukti_prestasi;
        $file_hasil_pertandingan = public_path() . '/file_hasil_pertandingan/' . $file->hasil_pertandingan;
        Prestasi::destroy($id);
        if (file_exists($file_bukti_prestasi)) {
            @unlink($file_bukti_prestasi);
        }
        if (file_exists($file_hasil_pertandingan)) {
            @unlink($file_hasil_pertandingan);
        }
        return to_route('achievement')->with('success', 'Prestasi berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Prestasi::whereIn('id', $ids)->delete();

        return to_route('achievement')->with('success', 'Prestasi berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('prestasi')->delete();

        return to_route('achievement')->with(['success' => "Semua prestasi berhasil dihapus"]);
    }
}
