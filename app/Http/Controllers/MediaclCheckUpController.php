<?php

namespace App\Http\Controllers;

use App\Models\AsesmenAwalMedis;
use App\Models\MediaclCheckUp;
use App\Models\ResumeMedisRawatJalan;
use Inertia\Inertia;

class MediaclCheckUpController extends Controller
{
    Public Function getAsesmenAwalMedis($nik)
    {
        $data = AsesmenAwalMedis::join('pendaftaran_layanan', 'pendaftaran_layanan.pl_id', '=', 'medis_asesmen_awal_medis.aamp_pl_id')
        ->join('pendaftaran_registrasi', 'pendaftaran_registrasi.reg_kode', '=', 'pendaftaran_layanan.pl_reg_kode')
        ->join('pendaftaran_pasien', 'pendaftaran_pasien.ps_kode', '=', 'pendaftaran_registrasi.reg_pasien_kode')
        ->join('sdm_m_pegawai', 'sdm_m_pegawai.pgw_id', '=', 'medis_asesmen_awal_medis.aamp_dokter_id')
        ->where('ps_no_identitas', $nik)
        ->select('medis_asesmen_awal_medis.*', 'pendaftaran_pasien.*', 'sdm_m_pegawai.pgw_gelar_depan', 'sdm_m_pegawai.pgw_nama', 'sdm_m_pegawai.pgw_gelar_belakang')
        ->get();

        return response()->json($data);
    }

    Public Function getMCUResult($id)
    {
        $data = ResumeMedisRawatJalan::join('pendaftaran_layanan', 'pendaftaran_layanan.pl_id', '=', 'medis_resume_medis_rj.rmrj_pl_id')
        ->join('medis_asesmen_awal_perawat', 'medis_asesmen_awal_perawat.maap_pl_id', '=', 'pendaftaran_layanan.pl_id')
        ->join('pendaftaran_registrasi', 'pendaftaran_registrasi.reg_kode', '=', 'pendaftaran_layanan.pl_reg_kode')
        ->join('pendaftaran_pasien', 'pendaftaran_pasien.ps_kode', '=', 'pendaftaran_registrasi.reg_pasien_kode')
        ->join('sdm_m_pegawai', 'sdm_m_pegawai.pgw_id', '=', 'medis_resume_medis_rj.rmrj_dokter_id')
        ->where('rmrj_id', $id)
        ->select('pendaftaran_layanan.pl_reg_kode', 'medis_asesmen_awal_perawat.maap_created_at', 'medis_resume_medis_rj.*', 'pendaftaran_pasien.*', 'sdm_m_pegawai.pgw_gelar_depan', 'sdm_m_pegawai.pgw_nama', 'sdm_m_pegawai.pgw_gelar_belakang')
        ->first();
        // return response()->json($data);
        return Inertia::render('MCUResults', [
            'data' => $data
        ]);
    }
}
