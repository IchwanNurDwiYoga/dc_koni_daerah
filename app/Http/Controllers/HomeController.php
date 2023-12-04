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

        // $event is 3 recent upcoming event based on event tanggal_mulai to tanggal_selesai
        $event = Event::where('tanggal_mulai', '>=', date('Y-m-d'))->orderBy('tanggal_mulai')->take(3)->get();

        $prestasi = Prestasi::with('cabor', 'event')->get();

        $allEmas = Prestasi::where('medali', 'emas')->get();
        $emas = [];
        foreach ($allEmas as $key => $value) {
            foreach ($value->atlet_id as $key => $value) {
                if (array_key_exists($value, $emas)) {
                    $emas[$value] += 1;
                } else {
                    $emas[$value] = 1;
                }
            }
        }
        $allPerak = Prestasi::where('medali', 'perak')->get();
        $perak = [];
        foreach ($allPerak as $key => $value) {
            foreach ($value->atlet_id as $key => $value) {
                if (array_key_exists($value, $perak)) {
                    $perak[$value] += 1;
                } else {
                    $perak[$value] = 1;
                }
            }
        }
        $allPerunggu = Prestasi::where('medali', 'perunggu')->get();
        $perunggu = [];
        foreach ($allPerunggu as $key => $value) {
            foreach ($value->atlet_id as $key => $value) {
                if (array_key_exists($value, $perunggu)) {
                    $perunggu[$value] += 1;
                } else {
                    $perunggu[$value] = 1;
                }
            }
        }
        $topFiveAthlete = [];

        foreach ($emas as $key => $value) {
            if (array_key_exists($key, $perak)) {
                if (array_key_exists($key, $perunggu)) {
                    $topFiveAthlete[$key] = ['emas' => $emas[$key], 'perak' => $perak[$key], 'perunggu' => $perunggu[$key]];
                } else {
                    $topFiveAthlete[$key] = ['emas' => $emas[$key], 'perak' => $perak[$key]];
                }
            } else {
                if (array_key_exists($key, $perunggu)) {
                    $topFiveAthlete[$key] = ['emas' => $emas[$key], 'perunggu' => $perunggu[$key]];
                } else {
                    $topFiveAthlete[$key] = ['emas' => $emas[$key]];
                }
            }
        }

        // TODO : sort topFiveAthlete by emas, perak, perunggu
        // /* TODO:  <04-12-23, > */

        // dd($topFiveAthlete->unique('atlet_id')->take(5));

        return Inertia::render('Home',[
            'sports' => $sports,
            'athlete' => $athlete,
            'coach' => $coach,
            'venue' => $venue,
            'referee' => $referee,
            'administrator' => $administrator,
            'sportsAdministrator' => $sportsAdministrator,
            'event' => $event,
            // 'topFiveAthlete' => $topFiveAthlete->unique('atlet_id')->take(5),
            // 'prestasi' => $prestasi,
        ]);
    }
}
