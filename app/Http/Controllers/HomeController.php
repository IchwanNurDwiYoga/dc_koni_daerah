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
        $athlete = Atlet::with('cabor')->with('prestasi')->get();
        $coach = Pelatih::with('cabor')->get();
        $venue = Venue::all();
        $referee = Wasit::with('cabor')->get();
        $administrator = PengurusKoni::all();
        $sportsAdministrator = PengurusProvinsiCabor::with('cabor')->get();

        // $event is 3 recent upcoming event based on event tanggal_mulai to tanggal_selesai
        $event = Event::where('tanggal_mulai', '>=', date('Y-m-d'))->orderBy('tanggal_mulai')->take(3)->get();

        $prestasi = Prestasi::with('atlet')->with('atlet.cabor')->get();

        $topFiveAthlete = $prestasi->sortByDesc('emas')->take(5);
        $topFiveAthlete = $topFiveAthlete->merge($prestasi->sortByDesc('perak')->take(5));
        $topFiveAthlete = $topFiveAthlete->merge($prestasi->sortByDesc('perunggu')->take(5));

        return Inertia::render('Home',[
            'sports' => $sports,
            'athlete' => $athlete,
            'coach' => $coach,
            'venue' => $venue,
            'referee' => $referee,
            'administrator' => $administrator,
            'sportsAdministrator' => $sportsAdministrator,
            'event' => $event,
            'topFiveAthlete' => $topFiveAthlete->unique('atlet_id')->take(5),
            'prestasi' => $prestasi,
        ]);
    }
}
