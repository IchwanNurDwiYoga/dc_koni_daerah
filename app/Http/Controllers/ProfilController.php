<?php
namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Diklat;
use App\Models\Event;
use App\Models\FasePertandingan;
use App\Models\NomorPertandingan;
use App\Models\Pelatih;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class ProfilController extends Controller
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
        $validator = Validator::make($request->all(), [
            'atlet_id' => 'required',
            'cabor'=> 'required',
            'event' => 'required',
            'nomor_pertandingan' => 'required',
            'fase' => 'required'
        ]);

        if ($validator->fails()) {
            return to_route('achievement')->with('error', $validator->errors()->first());
        }

        Prestasi::create([
            'atlet_id' => $request->atlet_id,
            'event_id' => $request->event,
            'nomor_pertandingan_id' => $request->nomor_pertandingan,
            'medali' => $request->medali,
            'cabor_id' => $request->cabor,
            'fase_id' => $request->fase
        ]);

        return to_route('achievement')->with('success', 'Prestasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestasi $prestasi)
    {
        $prestasi = Prestasi::orderBy('created_at', 'desc')->with('cabor', 'event', 'nomor_pertandingan', 'fase')->get();
        $event = Event::orderBy('created_at', 'desc')->get();
        $cabor = Cabor::orderBy('created_at', 'desc')->get();
        $nomorPertandingan = NomorPertandingan::orderBy('created_at', 'desc')->get();
        $fase = FasePertandingan::orderBy('created_at', 'desc')->get();
        $atlet = Atlet::orderBy('created_at', 'desc')->with('profil')->with('cabor')->get();
        return Inertia::render('Achievement', [
            'data' => $prestasi,
            'event' => $event,
            'cabor' => $cabor,
            'nomorPertandingans' => $nomorPertandingan,
            'fase' => $fase,
            // 'atlet' => $atlet,
        ]);
    }

    public function showDetail($id)
    {
        $atlet = Atlet::where('id', $id)->with('cabor')->with('profil')->first();

        $id = intval($id);

        $prestasi = Prestasi::whereJsonContains('atlet_id', $id)->with('event', 'cabor', 'nomor_pertandingan', 'fase')->get();
        $pelatih = Pelatih::where('cabor_id', $atlet->cabor_id)->with('cabor', 'profil')->get();
        $event = Event::orderBy('created_at', 'desc')->get();
        $cabor = Cabor::orderBy('created_at', 'desc')->get();
        $nomorPertandingan = NomorPertandingan::orderBy('created_at', 'desc')->get();
        $fase = FasePertandingan::orderBy('created_at', 'desc')->get();
        $diklat = Diklat::where('peserta_id', $id)->where('status_peserta', 'ATLET')->get();
        // $diklat = Diklat::where('atlet_id', $id)->with('atlet.profil')->get();


        $pembinaan = $this->getTotalPembinaanPerTahun($id);

        $monitoring = $this->formatMonitoringData($this->getMedaliPerEvent($id));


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
        ]);
    }

    public function getNomorPertandingan($eventId, $caborId)
    {
        $nomorPertandingan = NomorPertandingan::where('event_id', $eventId)->where('cabor_id', $caborId)->get();

        return response()->json($nomorPertandingan);
    }

    public function getAtlet($caborId)
    {
        $atlet = Atlet::where('cabor_id', $caborId)->with('profil')->get();

        return response()->json($atlet);
    }

    public function getAtletAwarded($atlet_id)
    {
        $atlet = Atlet::where('id', $atlet_id)->with('profil')->get();
        return response()->json($atlet);
    }

    public function verify(Request $request)
    {
        $prestasi = Prestasi::find($request->id);

        $prestasi->update([
            'is_verified' => $request->data['is_verified'],
        ]);

        return to_route('achievement')->with('success', 'Prestasi berhasil diverifikasi');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestasi $prestasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $prestasi = Prestasi::find($id);

        $validator = Validator::make($request->all(), [
            'data.emas' => 'required ',
            'data.perak' => 'required',
            'data.perunggu' => 'required',
            'data.atlet_id' => 'required',
            'data.event_id' => 'required',
        ]);

        $validator->getTranslator()->setLocale('id');

        if ($validator->fails()) {
            return to_route('achievement')->with('error', $validator->errors()->first());
        }

        $prestasi->update([
            'emas' => $request->data['emas'],
            'perak' => $request->data['perak'],
            'perunggu' => $request->data['perunggu'],
            'atlet_id' => $request->data['atlet_id'],
            'event_id' => $request->data['event_id'],
        ]);

        return to_route('achievement')->with('success', 'Prestasi berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Prestasi::destroy($id);

        return to_route('achievement')->with('success', 'Prestasi berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        Prestasi::whereIn('id', $ids)->delete();

        return to_route('achievement')->with('success', 'Prestasi berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('prestasi')->delete();

        return to_route('achievement')->with(['success' => "Semua prestasi berhasil dihapus"]);
    }
}
