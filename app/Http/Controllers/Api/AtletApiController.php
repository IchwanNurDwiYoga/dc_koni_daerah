<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AtletResource;
use App\Http\Resources\KoniResources;
use App\Http\Resources\ProfilAtletResource;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Diklat;
use App\Models\Event;
use App\Models\FasePertandingan;
use App\Models\NomorPertandingan;
use App\Models\Pelatih;
use App\Models\PemeriksaanFisik;
use App\Models\PesertaEvent;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class AtletApiController extends Controller
{

    Public Function totalAtlet()
    {
        $total = Atlet::count();
        return response()->json(['total_atlet'=>$total]);
    }

    Public Function allAtlet()
    {
        $atlet = Atlet::with('profil','cabor')
            ->get();
        return AtletResource::collection($atlet);
    }

    Public Function profilAtlet($id)
    {
        $atlet = Atlet::with('profil', 'cabor')->findOrFail($id);
        $pelatih = Pelatih::with('profil:id,nama')
            ->where('id', $atlet->pelatih_id)
            ->first();
        $prestasi = Prestasi::whereJsonContains('atlet_id', $atlet->id)
            ->with('event:id,nama', 'nomor_pertandingan:id,nomor,gender', 'fase:id,fase')
            ->get();

        return new ProfilAtletResource(['atlet' => $atlet, 'pelatih' => $pelatih, 'prestasi' => $prestasi]);
    }

    public function topTenAthlet()
    {
        $medals = ['emas', 'perak', 'perunggu'];
        $medalCounts = [];

        foreach ($medals as $medal) {
            if (isset($eventId)) {
                $allMedals = Prestasi::where('medali', $medal)->where('event_id', $eventId)->get();
            } else {
                $allMedals = Prestasi::where('medali', $medal)->get();
            }

            foreach ($allMedals as $medalRecord) {
                foreach ($medalRecord->atlet_id as $athleteId) {
                    $medalCounts[$athleteId][$medal] = isset($medalCounts[$athleteId][$medal]) ? $medalCounts[$athleteId][$medal] + 1 : 1;
                }
            }
        }

        $topTenAthlete = collect($medalCounts)
            ->sortByDesc(function ($ath) {
                return $ath['emas'] ?? 0;
            })
            ->take(10)
            ->toArray();

        $athleteIds = array_keys($topTenAthlete);


        $athletes = Atlet::whereIn('id', $athleteIds)->with('cabor', 'profil')->get();


        foreach ($athletes as $ath) {
            $athleteId = $ath->id;

            if (isset($topTenAthlete[$athleteId])) {
                $medalCounts = $topTenAthlete[$athleteId];
                $ath->medalCounts = $medalCounts;
            }
        }

        $athArr = $athletes->sortByDesc(function ($ath) {
            return $ath->medalCounts['emas'] ?? 0;
        });

        return new KoniResources(true, 'Data Top Ten Atlet', $athArr->values()->all());
    }

    public function showDetail($id)
    {
        $atlet = Atlet::where('id', $id)->get();
        $data = Atlet::where('atlet.id', $id)
            ->join('profil', 'profil.id', '=', 'atlet.profil_id')
            ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
            ->select('profil.*', 'atlet.*',  'cabor.nama AS nama_cabor', 'cabor.foto AS foto_cabor', 'atlet.id AS atlet_id', 'cabor.id AS id_cabor')
            ->get();
        return response()->json($data);
    }

    public function getPelatihAtlet($id)
    {
        $atlet = Atlet::where('id', $id)->with('cabor', 'pelatih')->with('profil')->first();
        $pelatih = Pelatih::where('pelatih.id', $atlet->pelatih_id)
            ->join('profil', 'profil.id', '=', 'pelatih.profil_id')
            ->select('profil.*', 'pelatih.id AS id_pelatih')
            ->get();
        return response()->json($pelatih);
    }

    public function getPrestasiAtlet($id)
    {
        $id = intval($id);
        $prestasi = Prestasi::whereJsonContains('prestasi.atlet_id', $id)
            ->join('event', 'event.id', '=', 'prestasi.event_id')
            ->join('cabor', 'cabor.id', '=', 'prestasi.cabor_id')
            ->join('nomor_pertandingan', 'nomor_pertandingan.id', '=', 'prestasi.nomor_pertandingan_id')
            ->join('fase_pertandingan', 'fase_pertandingan.id', '=', 'prestasi.fase_id')
            ->select('prestasi.*', 'event.*', 'cabor.*', 'nomor_pertandingan.*', 'fase_pertandingan.*', 'event.nama AS nama_event', 'cabor.nama AS nama_cabor')
            ->orderBy('event.tanggal_mulai', 'desc')
            ->get();

        return response()->json($prestasi);
    }

    public function getMedaliAtlet($id)
    {
        $atlet = Atlet::where('id', $id)->with('cabor', 'pelatih')->with('profil')->first();

        $id = intval($id);
        $monitoring = $this->formatMonitoringData($this->getMedaliPerEvent($id));
        return response()->json($monitoring);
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

    Public Function getPesertaEvent()
    {
        $pesertaEvent = PesertaEvent::where('event_id', 62)
        ->join('atlet', 'atlet.id', '=', 'peserta_event.atlet_id')
        ->join('profil', 'profil.id', '=', 'atlet.profil_id')
        ->join('cabor', 'cabor.id', '=', 'atlet.cabor_id')
        ->select('profil.nama as nama', 'cabor.nama as cabor', 'peserta_event.atlet_id')
        ->get();
        // return response()->json($peserta);
        return AtletResource::collection($pesertaEvent);
    }

    Public Function getCountAtlthete()
    {
        $atlet = PesertaEvent::where('event_id', 62)->get()->count();
        return response()->json($atlet);
    }

}
