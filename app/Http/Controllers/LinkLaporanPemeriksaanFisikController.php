<?php

namespace App\Http\Controllers;

use App\Models\AgendaPemeriksaanFisik;
use App\Models\LinkLaporanPemeriksaanFisik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LinkLaporanPemeriksaanFisikController extends Controller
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
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'agenda'=>'required',
            'cabor'=>'required',
            'gender_atlet'=>'required',
            'link_laporan'=>'required',
        ]);

        $validator->getTranslator()->setLocale('id');
        
        if ($validator->fails()) {
            return to_route('physicalCheck')->with('error', $validator->errors()->first());
        }

        if($request->agenda === 'Agenda Baru'){
            $agenda_id = AgendaPemeriksaanFisik::create([
                'nama_agenda' => $request->agenda_baru
            ]);

            LinkLaporanPemeriksaanFisik::create([
                'agenda_pf_id'=>$agenda_id->id,
                'cabor_id'=>$request->cabor,
                'gender_atlet_cabor'=> $request->gender_atlet,
                'link_laporan'=> $request->link_laporan,
            ]);
        return to_route('physicalCheck')->with('success', 'File Pemeriksaan Fisik Berhasil Di Tambahkan');
        }

        LinkLaporanPemeriksaanFisik::create([
            'agenda_pf_id'=>$request->agenda,
            'cabor_id'=>$request->cabor,
            'gender_atlet_cabor'=> $request->gender_atlet,
            'link_laporan'=> $request->link_laporan,
        ]);

        return to_route('physicalCheck')->with('success', 'File Pemeriksaan Fisik Berhasil Di Tambahkan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(LinkLaporanPemeriksaanFisik $linkLaporanPemeriksaanFisik)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LinkLaporanPemeriksaanFisik $linkLaporanPemeriksaanFisik)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LinkLaporanPemeriksaanFisik $linkLaporanPemeriksaanFisik)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        LinkLaporanPemeriksaanFisik::destroy('llpf_id',$id);
        return to_route('physicalCheck')->with('success', 'Link Data Pemeriksaan Berhasil Dihapus.');
    }
}
