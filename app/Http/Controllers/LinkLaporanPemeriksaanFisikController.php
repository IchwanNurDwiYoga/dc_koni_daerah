<?php

namespace App\Http\Controllers;

use App\Models\AgendaPemeriksaanFisik;
use App\Models\LinkLaporanPemeriksaanFisik;
use App\Models\NomorPertandingan;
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
        $validator = Validator::make($request->all(), [
            'agenda' => 'required',
            'cabor' => 'required',
            'gender_atlet' => 'required',
            'atlet_id' =>'required',
            'link_laporan' => 'required',
        ]);
        
        $validator->getTranslator()->setLocale('id_ID');
        
        if ($validator->fails()) {
            return to_route('physicalCheck')->with('error', $validator->errors()->first());
        }

        if ($request->agenda === 'Agenda Baru' && $request->nomor_pertandingan === 'baru') {
            $nomor_pertandingan = NomorPertandingan::create([
                'event_id' => $request->event,
                'cabor_id' => $request->cabor,
                'nomor' => $request->nomor_pertandingan_baru,
                'gender' => $request->gender
            ]);

            $agenda_id = AgendaPemeriksaanFisik::create([
                'nama_agenda' => $request->agenda_baru
            ]);

            LinkLaporanPemeriksaanFisik::create([
                'agenda_pf_id' => $agenda_id->id,
                'cabor_id' => $request->cabor,
                'nomor_pertandingan_id' => $nomor_pertandingan->id,
                'gender_atlet_cabor' => $request->gender_atlet,
                'link_laporan' => $request->link_laporan,
                'atlets_id' => json_encode($request->atlet_id)
            ]);
            return to_route('physicalCheck')->with('success', 'Link File Pemeriksaan Fisik Berhasil Di Tambahkan');
        } else if ($request->agenda === 'Agenda Baru' && $request->nomor_pertandingan !== 'baru') {
            $agenda_id = AgendaPemeriksaanFisik::create([
                'nama_agenda' => $request->agenda_baru
            ]);

            LinkLaporanPemeriksaanFisik::create([
                'agenda_pf_id' => $agenda_id->id,
                'cabor_id' => $request->cabor,
                'nomor_pertandingan_id' => $request->nomor_pertandingan,
                'gender_atlet_cabor' => $request->gender_atlet,
                'link_laporan' => $request->link_laporan,
                'atlets_id' => json_encode($request->atlet_id)
            ]);
            return to_route('physicalCheck')->with('success', 'Link File Pemeriksaan Fisik Berhasil Di Tambahkan');
        } else if ($request->agenda !== 'Agenda Baru' && $request->nomor_pertandingan === 'baru') {
            $nomor_pertandingan = NomorPertandingan::create([
                'event_id' => $request->event,
                'cabor_id' => $request->cabor,
                'nomor' => $request->nomor_pertandingan_baru,
                'gender' => $request->gender
            ]);

            LinkLaporanPemeriksaanFisik::create([
                'agenda_pf_id' => $request->agenda,
                'cabor_id' => $request->cabor,
                'nomor_pertandingan_id' => $nomor_pertandingan->id,
                'gender_atlet_cabor' => $request->gender_atlet,
                'link_laporan' => $request->link_laporan,
                'atlets_id' => json_encode($request->atlet_id)
            ]);
            return to_route('physicalCheck')->with('success', 'Link File Pemeriksaan Fisik Berhasil Di Tambahkan');
        } else {
            LinkLaporanPemeriksaanFisik::create([
                'agenda_pf_id' => $request->agenda,
                'cabor_id' => $request->cabor,
                'nomor_pertandingan_id' => $request->nomor_pertandingan,
                'gender_atlet_cabor' => $request->gender_atlet,
                'link_laporan' => $request->link_laporan,
                'atlets_id' => json_encode($request->atlet_id)
            ]);
            return to_route('physicalCheck')->with('success', 'Link File Pemeriksaan Fisik Berhasil Di Tambahkan');
        }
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
    public function update(Request $request, $id)
    {
        $link = LinkLaporanPemeriksaanFisik::find($id);
        $link->update([
            'link_laporan' => $request->data['link_laporan']
        ]);
        return to_route('physicalCheck')->with('success', 'Link Data Pemeriksaan Berhasil Diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        LinkLaporanPemeriksaanFisik::destroy('llpf_id', $id);
        return to_route('physicalCheck')->with('success', 'Link Data Pemeriksaan Berhasil Dihapus.');
    }
}
