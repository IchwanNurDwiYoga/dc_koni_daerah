<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\JenisEvent;
use App\Models\Pelatih;
use App\Models\Pembinaan;
use App\Models\PengurusKoni;
use App\Models\PengurusProvinsiCabor;
use App\Models\Prestasi;
use App\Models\Venue;
use App\Models\Wasit;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function show()
    {
        $sports = Cabor::with('atlet')->with('pelatih')->with('wasit')->with('pengurus_provinsi_cabor')->get();
        $athlete = Atlet::with('cabor')->with('profil')->get();
        $coach = Pelatih::with('cabor')->get();
        $venue = Venue::all();
        $referee = Wasit::with('cabor')->get();
        $administrator = PengurusKoni::whereNotIn('unit_id', [15])->get();
        $administratorRegency = PengurusKoni::where('unit_id', 15)->get();
        $sportsAdministrator = PengurusProvinsiCabor::with('cabor')->get();
        $event = Event::where('tanggal_mulai', '>=', date('Y-m-d'))->orderBy('tanggal_mulai')->take(3)->get();
        $allEvent = Event::all();
        $jenis = JenisEvent::all();

        $totalMedali = $this->getTotalMedali();
        $totalMedaliJenisEvent = $this->getTotalMedaliJenisEvent();

        $totalMedali = array_values($totalMedali);
        $totalMedaliJenisEvent = array_values($totalMedaliJenisEvent);

        $recentEvent = $this->getRecentEvent();
        if (!isset($recentEvent)) {
            $recentEvent = [];
        }

        $pembinaanPerTahun = $this->getTotalPembinaanPerTahun();

        $totalPembinaan = $this->getTotalPembinaan();

        $cabor = Cabor::all();

        $getTopTenAllEvents = $this->getTopTenAllEvents();

        // return response()->json($getTopTenAllEvents);

        return Inertia::render('Home',[
            'sports' => $sports,
            'athlete' => $athlete,
            'coach' => $coach,
            'venue' => $venue,
            'referee' => $referee,
            'administrator' => $administrator,
            'administratorRegency' => $administratorRegency,
            'sportsAdministrator' => $sportsAdministrator,
            'event' => $event,
            'totalMedali' => $totalMedali,
            'totalMedaliJenisEvent' => $totalMedaliJenisEvent,
            'allEvent' => $allEvent,
            'recentEvent' => $recentEvent,
            'pembinaanPerTahun' => $pembinaanPerTahun,
            'totalPembinaan' => $totalPembinaan,
            'cabor' => $cabor,
            'jenisEvent' => $jenis,
            'topTenAllEvents' => $getTopTenAllEvents,
        ]);
    }

    public function getTotalPembinaanPerCabor($caborId){
        // get cabor id just from get atlet with cabor id first
        $atlet = Atlet::where('cabor_id', $caborId)->get();
        $atletId = [];
        foreach ($atlet as $atletItem) {
            $atletId[] = $atletItem->id;
        }
        // get pembinaan with atlet id
        $pembinaan = Pembinaan::whereIn('atlet_id', $atletId)->orderBy('tahun')->get();
        $pembinaanPerTahun = [];
        foreach ($pembinaan as $pembinaanItem) {
            $tahun = $pembinaanItem->tahun;
            $nominal = $pembinaanItem->nominal;
            if (isset($pembinaanPerTahun[$tahun])) {
                $pembinaanPerTahun[$tahun] += $nominal;
            }else{
                $pembinaanPerTahun[$tahun] = $nominal;
            }
        }
        $pembinaanPerTahun = collect($pembinaanPerTahun)->map(function ($item, $key) {
            return [
                'tahun' => $key,
                'nominal' => $item
            ];
        });

        return $pembinaanPerTahun->values()->all();

    }

    public function getTopFiveRecent()
    {
        return $this->getTopFive(null);
    }

    public function getTotalPembinaanPerTahun()
    {
        // return data pembinaan per tahun buat format nya jadi
        // [
        //   ['tahun' => 2021,
        //   'nominal' => 1000000],
        // ]
        $pembinaan = Pembinaan::all()->sortBy('tahun');
        $pembinaanPerTahun = [];
        foreach ($pembinaan as $pembinaanItem) {
            $tahun = $pembinaanItem->tahun;
            $nominal = $pembinaanItem->nominal;
            if (isset($pembinaanPerTahun[$tahun])) {
                $pembinaanPerTahun[$tahun] += $nominal;
            }else{
                $pembinaanPerTahun[$tahun] = $nominal;
            }
        }
        $pembinaanPerTahun = collect($pembinaanPerTahun)->map(function ($item, $key) {
            return [
                'tahun' => $key,
                'nominal' => $item
            ];
        });
        // return as array
        return $pembinaanPerTahun->values()->all();
    }

    public function getTotalPembinaan()
    {
        $pembinaan = Pembinaan::all()->sortBy('tahun');
        $totalPembinaan = 0;
        foreach ($pembinaan as $pembinaanItem) {
            $totalPembinaan += $pembinaanItem->nominal;
        }
        return $totalPembinaan;
    }

    public function getTopFive($eventId)
    {
        $medals = ['emas', 'perak', 'perunggu'];
        $medalCounts = [];

        foreach ($medals as $medal) {
            if (isset($eventId)) {
                $allMedals = Prestasi::where('medali', $medal)->where('event_id', $eventId)->get();
            }else{
                $allMedals = Prestasi::where('medali', $medal)->get();
            }

            foreach ($allMedals as $medalRecord) {
                foreach ($medalRecord->atlet_id as $athleteId) {
                    $medalCounts[$athleteId][$medal] = isset($medalCounts[$athleteId][$medal]) ? $medalCounts[$athleteId][$medal] + 1 : 1;
                }
            }
        }

        $topFiveAthlete = collect($medalCounts)
            ->sortByDesc(function ($ath) {
                return $ath['emas'] ?? 0;
            })
            // ->take(5)
            ->toArray();

        $athleteIds = array_keys($topFiveAthlete);


        $athletes = Atlet::whereIn('id', $athleteIds)->with('cabor', 'profil')->get();


        foreach ($athletes as $ath) {
            $athleteId = $ath->id;

            if (isset($topFiveAthlete[$athleteId])) {
                $medalCounts = $topFiveAthlete[$athleteId];
                $ath->medalCounts = $medalCounts;
            }
        }

        $athArr = $athletes->sortByDesc(function ($ath) {
            return $ath->medalCounts['emas'] ?? 0;
        });

        return $athArr->values()->all();
    }

    public function getTopTenAllEvents()
    {
        $medals = ['emas', 'perak', 'perunggu'];
        $medalCounts = [];

        foreach ($medals as $medal) {
            if (isset($eventId)) {
                $allMedals = Prestasi::where('medali', $medal)->where('event_id', $eventId)->get();
            }else{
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

        return $athArr->values()->all();
    }

    public function getRecentEvent()
    {
            return Event::where('tanggal_mulai', '<=', date('Y-m-d'))->orderBy('tanggal_selesai', 'desc')->first();
    }

    public function getPrestasi($id=null)
    {
        if (!isset($id)) {
            $recentEvent = $this->getRecentEvent();
            if (!isset($recentEvent)) {
                return [];
            }
            return Prestasi::where('event_id', $recentEvent->id)->with('cabor', 'event', 'nomor_pertandingan')->get();
        }else{
            return Prestasi::where('event_id', $id)->with('cabor', 'event', 'nomor_pertandingan')->get();
        }
    }

    public function getTotalMedali($id = null): array
    {
        // Get all cabang olahraga
        $cabors = Cabor::all();

        // Initialize an array to store the total medals for each cabor
        $totalMedals = [];

        // Loop through all cabang olahraga
        foreach ($cabors as $cabor) {
            $caborId = $cabor->id;

            // Initialize counters for each medal type
            $totalMedals[$caborId] = [
                'cabor_id' => $caborId,
                'x' => $cabor->nama,
                'emas' => 0,
                'perak' => 0,
                'perunggu' => 0,
            ];

            // If $id is set, get prestasi for the specific event
            if (isset($id)) {
                $prestasi = Prestasi::where('event_id', $id)
                    ->where('cabor_id', $caborId)
                    ->get();
            } elseif ($this->getRecentEvent()===null ){
                // If there is no recent event, return empty array
                return [];
            }
            else {
                // Otherwise, get all prestasi for the most recent event
                $recentEvent = $this->getRecentEvent();
                $prestasi = Prestasi::where('event_id', $recentEvent->id)
                    ->where('cabor_id', $caborId)
                    ->get();
            }

            // Loop through the Prestasi data and calculate total medals for each cabor
            foreach ($prestasi as $prestasiItem) {
                switch ($prestasiItem->medali) {
                    case 'EMAS':
                        $totalMedals[$caborId]['emas']++;
                        break;
                    case 'PERAK':
                        $totalMedals[$caborId]['perak']++;
                        break;
                    case 'PERUNGGU':
                        $totalMedals[$caborId]['perunggu']++;
                        break;
                }
            }
        }

        // Return the total medals array
        return $totalMedals;
    }
    
    public function getTotalMedaliJenisEvent($id = null): array
    {
        // Get all cabang olahraga
        $events = Event::all();

        // Initialize an array to store the total medals for each cabor
        $totalMedals = [];

        // Loop through all cabang olahraga
        foreach ($events as $event) {
            $eventId = $event->id;
            $prestasis = Prestasi::with('cabor')
            ->where('event_id', $event->id)
            ->orderByDesc('cabor_id');
            $prestasi = $prestasis->get();
            // Initialize counters for each medal type
            $totalMedals[$eventId] = [
                'jenis_event' => $event->jenis,
                'event' => $event->nama,
                'cabor' => $prestasi,
                'emas' => 0,
                'perak' => 0,
                'perunggu' => 0,
            ];

                // Loop through the Prestasi data and calculate total medals for each cabor
                foreach ($prestasi as $prestasiItem) {
                    switch ($prestasiItem->medali) {
                        case 'EMAS':
                            $totalMedals[$eventId]['emas']++;
                            break;
                        case 'PERAK':
                            $totalMedals[$eventId]['perak']++;
                            break;
                        case 'PERUNGGU':
                            $totalMedals[$eventId]['perunggu']++;
                            break;
                    }
                }
        }

        $topEvent = collect($totalMedals)
            ->sortByDesc(function ($ath) {
                return $ath['emas'] ?? 0;
            })
            // ->take(5)
            ->toArray();
        return $topEvent;
    }
}
