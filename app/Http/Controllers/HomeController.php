<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\Pelatih;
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
        $administrator = PengurusKoni::all();
        $sportsAdministrator = PengurusProvinsiCabor::with('cabor')->get();
        $event = Event::where('tanggal_mulai', '>=', date('Y-m-d'))->orderBy('tanggal_mulai')->take(3)->get();
        $allEvent = Event::all();

        // $sortedTopFive = $this->getTopFiveAthlete();

        $prestasi = $this->getPrestasi();

        $totalMedali = $this->getTotalMedali();

        $totalMedali = array_values($totalMedali);

        $recentEvent = $this->getRecentEvent();
        if (!isset($recentEvent)) {
            $recentEvent = [];
        }

        return Inertia::render('Home',[
            'sports' => $sports,
            'athlete' => $athlete,
            'coach' => $coach,
            'venue' => $venue,
            'referee' => $referee,
            'administrator' => $administrator,
            'sportsAdministrator' => $sportsAdministrator,
            'event' => $event,
            // 'topFiveAthlete' => $sortedTopFive,
            // 'prestasi' => $prestasi,
            'totalMedali' => $totalMedali,
            'allEvent' => $allEvent,
            'recentEvent' => $recentEvent
        ]);
    }

    public function getTopFiveRecent()
    {
        return $this->getTopFive(null);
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
            ->take(5)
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

    public function getTotalMedali($id = null)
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
        // dd($totalMedals);

        // Return the total medals array
        return $totalMedals;
    }
}
