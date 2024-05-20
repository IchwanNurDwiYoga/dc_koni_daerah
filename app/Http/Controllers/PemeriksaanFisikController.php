<?php

namespace App\Http\Controllers;

use App\Models\AgendaPemeriksaanFisik;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\CaborPeserta;
use App\Models\Event;
use App\Models\LinkLaporanPemeriksaanFisik;
use App\Models\PemeriksaanFisik;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Psy\VersionUpdater\Downloader\FileDownloader;

class PemeriksaanFisikController extends Controller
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
        $validator = Validator::make($request->all(),[
            'agenda' => 'required',
            'cabor' => 'required',
            'atlet' => 'required',
            // 'pemeriksaanFisik' => ['required', 'mimes:pdf', 'max:500'],
            // 'file' =>'required'
        ]);
        
        $validator->getTranslator()->setLocale('id');
        
        if ($validator->fails()) {
            return to_route('physicalCheck')->with('error', $validator->errors()->first());
        }

        $atlet = Atlet::where('id', $request->atlet)->with('profil')->get();

        if($request->agenda_baru === null){
            $agenda = AgendaPemeriksaanFisik::where('id', $request->agenda)->first();
            $nama_agenda = $agenda->nama_agenda;
        }else{
            $nama_agenda = $request->agenda_baru;
        }

        $file = '';
        if($request->file){
            $doc = $request->file('file');
            foreach($doc as $uploadedFile){
                $name = $nama_agenda.' '. $atlet[0]->profil->nama . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('/file_pemeriksaan');
                $uploadedFile->move($destinationPath, $name);
                $file = $name;
            }
        }

        if($request->agenda === 'Agenda Baru'){
            $agenda_id = AgendaPemeriksaanFisik::create([
                'nama_agenda' => $request->agenda_baru
            ]);
            PemeriksaanFisik::create([
                'agenda_id'=> $agenda_id->id,
                'nama_pemeriksaan' => $request->agenda,
                'atlet_id' => $request->atlet,
                'cabor_id' => $request->cabor,
                'file_pemeriksaan' => $file,
                'level_fisik' => $request->level_fisik
            ]);
            return to_route('physicalCheck')->with('success', 'Data Pemeriksaan Fisik Berhasil Di Tambahkan');
        }

        $data = [
            'agenda_id'=> $request->agenda,
            'nama_pemeriksaan' => $request->agenda,
            'atlet_id' => $request->atlet,
            'cabor_id' => $request->cabor,
            'file_pemeriksaan' => $file,
            'level_fisik' => $request->level_fisik
        ];
        PemeriksaanFisik::create($data);

        return to_route('physicalCheck')->with('success', 'File Pemeriksaan Fisik Berhasil Di Tambahkan');

    }

    /**
     * Display the specified resource.
     */
    public function show(PemeriksaanFisik $pemeriksaanFisik)
    {
        $pemeriksaan_fisik = PemeriksaanFisik::getByRoleCabor()->with('cabor','agendaPemeriksaanFisik')->orderBy('pemeriksaan_fisik.created_at', 'desc')
        ->join('atlet', 'atlet.id', '=', 'pemeriksaan_fisik.atlet_id')
        ->join('profil', 'profil.id', '=', 'atlet.profil_id')
        ->select('pemeriksaan_fisik.*','atlet.id AS atlet_id', 'profil.nama AS nama')
        ->get();
        // return response()->json($pemeriksaan_fisik);
        $atlet = PesertaEvent::getByRoleCabor()
        ->join('event', 'event.id', '=', 'peserta_event.event_id')
        ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
        ->join('profil', 'profil.id', '=', 'atlet.profil_id')
        ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
        ->select(
            'peserta_event.id AS id_peserta_event', 
            'event.jenis', 'event.nama AS nama_event', 
            'cabor.nama AS nama_cabor',
            'profil.nama AS nama_atlet', 
            'profil.tempat_lahir',
            'profil.tanggal_lahir',
            'profil.jenis_kelamin',
            'profil.status',
            'profil.agama',
            'profil.pekerjaan',
            'profil.pendidikan_terakhir',
            'profil.nik',
            'profil.alamat', 
            'profil.provinsi', 
            'profil.kabupaten',
            'profil.nomor_hp',
            'atlet.*',
            )
        ->orderBy('profil.nama', 'desc')
        ->get();
        // $atlet = PesertaEvent::all();
        $cabor = CaborPeserta::getByRoleCabor()->with('cabor', 'event')->get();
        // $cabor = Cabor::all();
        $agenda = AgendaPemeriksaanFisik::all();

        $laporan = LinkLaporanPemeriksaanFisik::getByRoleCabor()->with('agendaPemeriksaanFisik', 'cabor', 'nomorPertandingan')->orderBy('created_at', 'desc')->get();

        $event = Event::orderBy('created_at', 'desc')->get();

        // return response()->json(['laporan pemeriksaan fisik'=>$laporan, 'agenda pf'=>$agenda]);
        return Inertia::render('PhysicalCheck', 
        [
            'data' => $pemeriksaan_fisik, 
            'atlet' => $atlet, 
            'cabor' => $cabor,
            'agenda' => $agenda,
            'link_laporan'=>$laporan,
            'event'=>$event
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PemeriksaanFisik $pemeriksaanFisik)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PemeriksaanFisik $pemeriksaanFisik)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $file = PemeriksaanFisik::find($id);
        $file_path = public_path().'/file_pemeriksaan/'.$file->file_pemeriksaan;
        PemeriksaanFisik::destroy($id);
        if(file_exists($file_path)){
            @unlink($file_path);
        }
        return to_route('physicalCheck')->with('success', 'Data Pemeriksaan Berhasil Dihapus.');
    }
    public function downloadFile(Request $request, $file)
    {
        $files_path = public_path() . '/file_pemeriksaan/' . $file;
        $headers = array(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        );
        if(file_exists($files_path)){
        return Response::download($files_path, $file, $headers);
        }else if(!file_exists($files_path)){
            return to_route('physicalCheck')->with('error', 'File '.$file.' Tidak Ditemukan');
        }
    }
}
