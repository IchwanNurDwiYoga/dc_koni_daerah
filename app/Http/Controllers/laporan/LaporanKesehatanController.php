<?php

namespace App\Http\Controllers\laporan;

use App\Http\Controllers\Controller;
use App\Models\Cabor;
use App\Models\PesertaEvent;
use App\Models\ResumeMedis;
use App\Models\ResumeMedisRawatJalan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LaporanKesehatanController extends Controller
{
    Public Function index()
    {

        $atlet = PesertaEvent::getByRoleCabor()
            ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
            ->join('profil', 'profil.id', '=', 'atlet.profil_id')
            ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
            ->select('profil.nama as nama_atlet', 'profil.nik', 'cabor.nama as cabor', 'atlet.id as atlet_id')
            ->get();
        $data = [];
        foreach($atlet as $atlet){
            $mcu = ResumeMedisRawatJalan::join('pendaftaran_layanan', 'pendaftaran_layanan.pl_id', '=', 'medis_resume_medis_rj.rmrj_pl_id')
            ->join('medis_asesmen_awal_perawat', 'medis_asesmen_awal_perawat.maap_pl_id', '=', 'pendaftaran_layanan.pl_id')
            ->join('pendaftaran_registrasi', 'pendaftaran_registrasi.reg_kode', '=', 'pendaftaran_layanan.pl_reg_kode')
            ->join('pendaftaran_pasien', 'pendaftaran_pasien.ps_kode', '=', 'pendaftaran_registrasi.reg_pasien_kode')
            ->join('sdm_m_pegawai', 'sdm_m_pegawai.pgw_id', '=', 'medis_resume_medis_rj.rmrj_dokter_id')
            ->where('ps_no_identitas', $atlet->nik)
            ->select('medis_asesmen_awal_perawat.maap_created_at', 'medis_resume_medis_rj.rmrj_id', 'medis_resume_medis_rj.rmrj_kesimpulan', 'pendaftaran_pasien.ps_nama', 'pendaftaran_pasien.ps_no_identitas')
            ->first();
            if($mcu === null){
                $data[] = ['id_atlet'=>$atlet->atlet_id, 'nama'=>$atlet->nama_atlet, 'cabor'=>$atlet->cabor, 'kesimpulan'=>'Tidak Ada Data', ];
            }else{
                if($mcu->rmrj_kesimpulan === 0){
                    $data[] = ['id_atlet'=>$atlet->atlet_id, 'nama'=>$atlet->nama_atlet, 'cabor'=>$atlet->cabor, 'tanggal_pemeriksaan'=>$mcu->maap_created_at, 'kesimpulan'=>'Fit',];
                } else if($mcu->rmrj_kesimpulan === 1){
                    $data[] = ['id_atlet'=>$atlet->atlet_id, 'nama'=>$atlet->nama_atlet, 'cabor'=>$atlet->cabor, 'tanggal_pemeriksaan'=>$mcu->maap_created_at, 'kesimpulan'=>'Fit Dengan Catatan',];
                } else {
                    $data[] = ['id_atlet'=>$atlet->atlet_id, 'nama'=>$atlet->nama_atlet, 'cabor'=>$atlet->cabor, 'tanggal_pemeriksaan'=>$mcu->maap_created_at, 'kesimpulan'=>'Unfit',];
                }
            }
        }
        $cabor = Cabor::orderBy('nama')->get();
        return Inertia::render('MedicalReportList', [
            'data' => $data,
            'cabor' => $cabor,
        ]);
    }
}
