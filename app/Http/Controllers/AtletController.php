<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\Diklat;
use App\Models\Profil;
use App\Models\Pelatih;
use App\Models\Prestasi;
use App\Models\Pembinaan;
use Illuminate\Http\Request;
use App\Models\AsesmenAwalMedis;
use App\Models\FasePertandingan;
use App\Models\LinkLaporanPemeriksaanFisik;
use App\Models\LokasiLatihan;
use App\Models\PemeriksaanFisik;
use App\Models\NomorPertandingan;
use Illuminate\Support\Facades\DB;
use App\Models\PengurusProvinsiCabor;
use App\Models\ResumeMedisRawatJalan;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Stmt\TryCatch;

class AtletController extends Controller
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
        if ($request->fotoFile === null && $request->foto_ktpFile === null) {
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required',
                'alamat_domisili' => 'required',
                'status_keatletan' => 'required'
            ]);
        } else if ($request->fotoFile !== null && $request->foto_ktpFile === null) {
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required',
                'alamat_domisili' => 'required',
                'status_keatletan' => 'required',
                'foto' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        } else if ($request->fotoFile === null && $request->foto_ktpFile !== null) {
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required',
                'alamat_domisili' => 'required',
                'status_keatletan' => 'required',
                'foto_ktp' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'nik' => 'required | unique:profil,nik',
                'cabor_id' => 'required',
                'alamat_domisili' => 'required',
                'status_keatletan' => 'required',
                'foto' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
                'foto_ktp' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        }

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('athlete')->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->foto) {
            $image = $request->file('fotoFile');
            foreach ($image as $uploadedFile) {
                $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/atlet');
                $uploadedFile->move($destinationPath, $name);
                $foto = 'atlet' . '/' . $name;
            }
        } else {
            $foto = null;
        }

        if ($request->foto_ktp) {
            $image = $request->file('foto_ktpFile');
            foreach ($image as $uploadedFile) {
                $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = storage_path('app/public/atlet');
                $uploadedFile->move($destinationPath, $name);
                $foto_ktp = 'atlet' . '/' . $name;
            }
        } else {
            $foto_ktp = null;
        }

        $profil = Profil::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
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
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
            'no_bpjs_kesehatan' => $request->nomor_bpjs_kes,
            'no_bpjs_ketenagakerjaan' => $request->nomor_bpjs_naker,
            'ukuran_baju' => $request->ukuran_baju,
            'ukuran_sepatu' => $request->ukuran_sepatu,
            'ukuran_training_spek' => $request->ukuran_training_spek,
            'ukuran_baju_kaos' => $request->ukuran_baju_kaos,
            'ukuran_topi' => $request->ukuran_topi,
            'ukuran_celana_training' => $request->ukuran_celana_training,
            'ukuran_jaket_training' => $request->ukuran_jaket_training,
            'alamat_domisili' => $request->alamat_domisili
        ]);

        Atlet::create([
            'profil_id' => $profil->id,
            'status_keatletan'=>$request->statusKeatletan,
            'provinsi_latihan' => $request->provinsi_latihan,
            'kabupaten_latihan' => $request->kabupaten_latihan,
            'kondisi_kesehatan' => $request->kondisi_kesehatan,
            'cabor_id' => $request->cabor_id,
            'pelatih_id' => $request->pelatih_id,
        ]);

        return to_route('athlete')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Atlet $atlet)
    {
        $atlet = Atlet::getByRoleCabor()
            ->orderBy('created_at', 'DESC')
            ->where('status_keatletan', 'KONI')
            ->with('cabor')
            ->with('pelatih', 'pelatih.profil')
            ->with('profil')
            ->get();

        $cabor = Cabor::getByRoleCabor()
            ->orderBy('nama')
            ->get();

        $pelatih = Pelatih::getByRoleCabor()
            ->with('profil')
            ->get();

        return Inertia::render('Athlete', [
            'data' => $atlet,
            'cabor' => $cabor,
            'pelatih' => $pelatih,
        ]);
    }
    
    public function showAtletNonKoni(Request $request, Atlet $atlet)
    {
        $atlet = Atlet::getByRoleCabor()
            ->orderBy('created_at', 'DESC')
            ->where('status_keatletan', 'NON-KONI')
            ->with('cabor')
            ->with('pelatih', 'pelatih.profil')
            ->with('profil')
            ->get();

        $cabor = Cabor::getByRoleCabor()
            ->orderBy('nama')
            ->get();

        $pelatih = Pelatih::getByRoleCabor()
            ->with('profil')
            ->get();

        return Inertia::render('AthleteNonKoni', [
            'data' => $atlet,
            'cabor' => $cabor,
            'pelatih' => $pelatih,
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->all();

        $profil = Profil::orderBy('created_at', 'DESC')->where('nama', 'LIKE', '%' . $query['search'] . '%')->get();

        $atlet = [];

        foreach ($profil as $item) {
            $search = Atlet::orderBy('created_at', 'DESC')->with('cabor')->with('profil')->where('profil_id', $item->id)->first();
            if ($search) {
                array_push($atlet, $search);
            }
        }

        return response()->json([
            'data' => $atlet,
        ]);
    }

    public function showDetail($id)
    {
        $atlet = Atlet::where('id', $id)->with('cabor', 'pelatih')->with('profil')->first();

        $id = intval($id);

        $prestasi = Prestasi::whereJsonContains('atlet_id', $id)->with('event', 'cabor', 'nomor_pertandingan', 'fase')->get();
        // $pelatih = Pelatih::where('cabor_id', $atlet->cabor_id)->with('cabor', 'profil')->get();
        $pelatih = Pelatih::where('id', $atlet->pelatih_id)->with('cabor', 'profil')->get();
        $event = Event::orderBy('created_at', 'desc')->get();
        $cabor = Cabor::getByRoleCabor()->orderBy('created_at', 'desc')->get();
        $nomorPertandingan = NomorPertandingan::orderBy('created_at', 'desc')->get();
        $fase = FasePertandingan::orderBy('created_at', 'desc')->get();
        $diklat = Diklat::latest()->where('peserta_id', $id)->where('status_peserta', 'ATLET')->get();
        $lokasiDiklat = Diklat::where('peserta_id', $id)->where('status_peserta', 'ATLET')->orderBy('tanggal', 'desc')->first();
        $pemeriksaanFisik = PemeriksaanFisik::where('atlet_id', $id)->orderBy('created_at', 'desc')->with('agendaPemeriksaanFisik')->get();
        $pembinaan = $this->getTotalPembinaanPerTahun($id);
        $monitoring = $this->formatMonitoringData($this->getMedaliPerEvent($id));
        $mcu = ResumeMedisRawatJalan::join('pendaftaran_layanan', 'pendaftaran_layanan.pl_id', '=', 'medis_resume_medis_rj.rmrj_pl_id')
            ->join('medis_asesmen_awal_perawat', 'medis_asesmen_awal_perawat.maap_pl_id', '=', 'pendaftaran_layanan.pl_id')
            ->join('pendaftaran_registrasi', 'pendaftaran_registrasi.reg_kode', '=', 'pendaftaran_layanan.pl_reg_kode')
            ->join('pendaftaran_pasien', 'pendaftaran_pasien.ps_kode', '=', 'pendaftaran_registrasi.reg_pasien_kode')
            ->join('sdm_m_pegawai', 'sdm_m_pegawai.pgw_id', '=', 'medis_resume_medis_rj.rmrj_dokter_id')
            ->where('ps_no_identitas', $atlet->profil->nik)
            ->select('medis_asesmen_awal_perawat.maap_created_at', 'medis_resume_medis_rj.rmrj_id', 'medis_resume_medis_rj.rmrj_kesimpulan', 'pendaftaran_pasien.ps_nama')
            ->get();

        $lokasiLatihan = LokasiLatihan::all();

        $link_laporan_pemeriksaan_fisik = LinkLaporanPemeriksaanFisik::whereJsonContains('atlets_id', $id)->with('agendaPemeriksaanFisik')->orderBy('created_at', 'desc')->get();

        return Inertia::render('AthleteDetail', [
            'data' => $atlet,
            'event' => $event,
            'prestasi' => $prestasi,
            'pelatih' => $pelatih,
            'cabor' => $cabor,
            'nomorPertandingan' => $nomorPertandingan,
            'fase' => $fase,
            'pembinaan' => $pembinaan,
            'monitoring' => $monitoring,
            'diklat' => $diklat,
            'pemeriksaanFisik' => $pemeriksaanFisik,
            'lokasiDiklat' => $lokasiDiklat,
            'mcu' => $mcu,
            'lokasiLatihan' => $lokasiLatihan,
            'link_laporan' => $link_laporan_pemeriksaan_fisik

        ]);
    }

    public function getMedaliPerEvent($id)
    {
        $prestasi = Prestasi::whereJsonContains('atlet_id', $id)->with('event', 'cabor', 'nomor_pertandingan', 'fase')->get();

        $medaliPerEvent = [];
        foreach ($prestasi as $prestasiItem) {
            $event = $prestasiItem->event->nama;
            $medali = $prestasiItem->medali;
            if (isset($medaliPerEvent[$event])) {
                $medaliPerEvent[$event][$medali] = isset($medaliPerEvent[$event][$medali]) ? $medaliPerEvent[$event][$medali] + 1 : 1;
            } else {
                $medaliPerEvent[$event] = [
                    'EMAS' => 0,
                    'PERAK' => 0,
                    'PERUNGGU' => 0,
                ];
                $medaliPerEvent[$event][$medali] = 1;
            }
        }

        $medaliPerEvent = array_map(function ($value, $key) {
            return ['event' => $key, 'medali' => $value];
        }, $medaliPerEvent, array_keys($medaliPerEvent));

        return array_values($medaliPerEvent);
    }

    public function formatMonitoringData($data)
    {
        // ubah format getMedaliPerEvent data menjadi :
        // [
        //  [
        //
        //  'emas' =>
        //    [
        //    [
        //      'x' => 'nama event',
        //      'y' => 1
        //    ],
        //    [
        //    'x' => 'nama event',
        //    'y' => 0
        //    ]
        //  ],
        //  [
        //  'perak' => [
        //      [
        //          'x' => 'nama event',
        //          'y' => 1
        //      ],
        //      [
        //          'x' => 'nama event',
        //          'y' => 0
        //      ]
        //      ]
        //  ],
        //  [
        //  'perunggu' => [
        //      [
        //          'x' => 'nama event',
        //          'y' => 1
        //      ],
        //      [
        //          'x' => 'nama event',
        //          'y' => 0
        //      ]
        //      ]
        //  ],
        //  ]
        //


        $medaliPerEvent = [];

        foreach ($data as $dataItem) {
            $medali = $dataItem['medali'];
            $event = $dataItem['event'];
            foreach ($medali as $medaliItem => $medaliValue) {
                if (isset($medaliPerEvent[$medaliItem])) {
                    array_push($medaliPerEvent[$medaliItem], ['x' => $event, 'y' => $medaliValue]);
                } else {
                    $medaliPerEvent[$medaliItem] = [];
                    array_push($medaliPerEvent[$medaliItem], ['x' => $event, 'y' => $medaliValue]);
                }
            }
        }

        return array_values($medaliPerEvent);
    }


    public function getTotalPembinaanPerTahun($id)
    {

        // return data pembinaan per tahun buat format nya jadi
        // [
        //   ['tahun' => 2021,
        //   'nominal' => 1000000],
        // ]
        $pembinaan = Pembinaan::where('atlet_id', $id)->with('atlet.profil')->orderBy('tahun')->get();
        $pembinaanPerTahun = [];
        foreach ($pembinaan as $pembinaanItem) {
            $tahun = $pembinaanItem->tahun;
            $nominal = $pembinaanItem->nominal;
            if (isset($pembinaanPerTahun[$tahun])) {
                $pembinaanPerTahun[$tahun] += $nominal;
            } else {
                $pembinaanPerTahun[$tahun] = $nominal;
            }
        }

        $pembinaanPerTahun = array_map(function ($value, $key) {
            return ['tahun' => $key, 'nominal' => $value];
        }, $pembinaanPerTahun, array_keys($pembinaanPerTahun));

        // return as array
        return array_values($pembinaanPerTahun);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Atlet $atlet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $atlet = Atlet::find($id);
        $profil = Profil::find($atlet->profil_id);

        if ($request->data['fotoFile'] !== null && $request->data['foto_ktpFile'] !== null) {
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.cabor_id' => 'required',
                'data.alamat_domisili' => 'required',
                'data.fotoFile' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
                'data.foto_ktpFile' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024'],
            ]);
        } else if ($request->data['foto_ktpFile']) {
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.cabor_id' => 'required',
                'data.alamat_domisili' => 'required',
                'data.foto_ktpFile' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        } else if ($request->data['fotoFile']) {
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.cabor_id' => 'required',
                'data.alamat_domisili' => 'required',
                'data.fotoFile' => ['mimes:jpg,jpeg,png,svg,gif', 'max:1024']
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'data.nama' => 'required',
                'data.nik' => 'required | unique:profil,nik,' . $profil->id . ',id',
                'data.cabor_id' => 'required',
                'data.alamat_domisili' => 'required'
            ]);
        }

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return redirect('athlete/detail/' . $id)->with('error', $validator->errors()->first());
        }

        $foto = '';
        $foto_ktp = '';

        if ($request->data['is_photo_removed']) {
            $image_path = storage_path() . $atlet->profil->foto;
            if (file_exists($image_path) && !is_dir($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/atlet');
                    $uploadedFile->move($destinationPath, $name);
                    $foto = 'atlet' . '/' . $name;
                }
            } else {
                $foto = 'https://via.placeholder.com/150x200';
            }
        } else {
            $foto = $atlet->profil->foto;
        }

        if ($request->data['is_photo_ktp_removed']) {
            $image_path = public_path() . $atlet->profil->foto_ktp;
            if (file_exists($image_path) && !is_dir($image_path)) {
                unlink($image_path);
            }
            $image = $request->data['foto_ktp'];
            if ($image) {
                foreach ($image as $uploadedFile) {
                    $name = time() + 1 . '.' . $uploadedFile->getClientOriginalExtension();
                    $destinationPath = storage_path('app/public/atlet');
                    $uploadedFile->move($destinationPath, $name);
                    $foto_ktp = 'atlet' . '/' . $name;
                }
            } else {
                $foto_ktp = 'https://via.placeholder.com/150x200';
            }
        } else {
            $foto_ktp = $atlet->profil->foto_ktp;
        }

        $profil->update([
            'nama' => $request->data['nama'],
            'nik' => $request->data['nik'],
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
            'foto' => $foto,
            'foto_ktp' => $foto_ktp,
            'no_bpjs_kesehatan' => $request->data['no_bpjs_kes'],
            'no_bpjs_ketenagakerjaan' => $request->data['no_bpjs_naker'],
            'ukuran_baju' => $request->data['ukuran_baju'],
            'ukuran_sepatu' => $request->data['ukuran_sepatu'],
            'ukuran_training_spek' => $request->data['ukuran_training_spek'],
            'ukuran_baju_kaos' => $request->data['ukuran_baju_kaos'],
            'ukuran_topi' => $request->data['ukuran_topi'],
            'ukuran_celana_training' => $request->data['ukuran_celana_training'],
            'ukuran_jaket_training' => $request->data['ukuran_jaket_training'],
            'alamat_domisili' => $request->data['alamat_domisili']
        ]);

        $atlet->update([
            'provinsi_latihan' => $request->data['provinsi_latihan'],
            'kabupaten_latihan' => $request->data['kabupaten_latihan'],
            'kondisi_kesehatan' => $request->data['kondisi_kesehatan'],
            'cabor_id' => $request->data['cabor_id'],
            'pelatih_id' => $request->data['pelatih_id'],
            'status_keatletan' => $request->data['status_keatletan']
        ]);


        return redirect('athlete/detail/' . $id)->with('success', 'Data berhasil diubah');
    }

    public function statusUpdate(Request $request, $id)
    {
        $atlet = Atlet::find($id);
        $atlet->update([
            'is_aktif' => $request->data['is_aktif']
        ]);
        return redirect('athlete')->with('success', 'Status Atlet berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = Atlet::find($id);
        if ($image->profil->foto !== null) {
            $image_path = public_path() . $image->profil->foto;
        }
        if ($image->profil->foto_ktp !== null) {
            $image_path_ktp = public_path() . $image->profil->foto_ktp;
        }

        Atlet::destroy($id);
        Profil::destroy($image->profil_id);

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        if (file_exists($image_path_ktp)) {
            unlink($image_path_ktp);
        }

        return to_route('athlete')->with('success', 'Data berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        $profilImageId = [];
        foreach ($ids as $id) {
            $image = Atlet::find($id);
            array_push($profilImageId, $image->profil_id);
            $image_path = public_path() . $image->profil->foto;
            $image_path_ktp = public_path() . $image->profil->foto_ktp;

            if (file_exists($image_path)) {
                unlink($image_path);
            }

            if (file_exists($image_path_ktp)) {
                unlink($image_path_ktp);
            }
        }

        Atlet::whereIn('id', $ids)->delete();

        Profil::whereIn('id', $profilImageId)->delete();

        return to_route('athlete')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('atlet')->delete();

        $files = glob(public_path('/assets/img/atlet/*'));
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }

        // TODO:
        // When delete atlet, is profile deleted also? or no?
        // if profile is not deleted, so when we create other atlet using same profil, how is it work? is it have option to chose the profile?

        return to_route('athlete')->with('success', 'Data berhasil dikosongkan');
    }

    Public Function namaDepan()
    {
        $data = Atlet::with('profil:id,nama')->get();
        // return response()->json($data);

        $namaDepan = [];

        foreach($data as $nama){
            $namaAtlet = $nama->profil->nama;
            $nama = explode(' ', $namaAtlet)[0];
            $formattedName = 
            array_push($namaDepan, str_replace(' ', '', strtolower($namaAtlet)));
        }

        return response()->json($namaDepan);
    }
}
