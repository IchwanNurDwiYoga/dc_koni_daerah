<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrestasiResource;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class PrestasiApiController extends Controller
{
    Public Function prestasiAtlet($id)
    {
        $id = intval($id);
        $prestasi = Prestasi::whereJsonContains('prestasi.atlet_id', $id)
            ->join('event', 'event.id', '=', 'prestasi.event_id')
            ->join('cabor', 'cabor.id', '=', 'prestasi.cabor_id')
            ->join('nomor_pertandingan', 'nomor_pertandingan.id', '=', 'prestasi.nomor_pertandingan_id')
            ->join('fase_pertandingan', 'fase_pertandingan.id', '=', 'prestasi.fase_id')
            ->select('cabor.nama AS cabor', 'event.nama AS event', 'nomor_pertandingan.nomor as nomor', 'prestasi.medali', 'nomor_pertandingan.gender', 'fase_pertandingan.fase', )
            ->orderBy('event.tanggal_mulai', 'desc')
            ->get();
        return new PrestasiResource($prestasi);
    }
}
