<?php

use App\Http\Controllers\Api\AtletApiController;
use App\Http\Controllers\Api\AuthenticationContrller;
use App\Http\Controllers\Api\CaborApiController;
use App\Http\Controllers\Api\Event\CaborEventApiController;
use App\Http\Controllers\Api\Event\HasilPertandinganApiController;
use App\Http\Controllers\Api\Event\JadwalKeberangkatanApiController;
use App\Http\Controllers\Api\Event\JadwalPertandinganApiController;
use App\Http\Controllers\Api\Event\LokasiPertandinganApiController;
use App\Http\Controllers\Api\Event\MedaliApiController;
use App\Http\Controllers\Api\Event\PenginapanApiController;
use App\Http\Controllers\Api\Event\PICEventApiController;
use App\Http\Controllers\Api\Event\PrestasiApiController;
use App\Http\Controllers\Api\Event\VenueEventApiController;
use App\Http\Controllers\Api\PelatihApiController;
use App\Http\Controllers\Api\PengurusKoniApiController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Http\Controllers\NomorPertandinganApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/cabor', [CaborApiController::class, 'index']);
Route::get('/cabor/search/{name}', [CaborApiController::class, 'search']);
Route::get('/atlet-cabor/{id}', [CaborApiController::class, 'getAtletCabor']);
Route::get('/cabor-detail/{id}', [CaborApiController::class, 'caborDetail']);

// total data
Route::get('/total-cabor',[CaborApiController::class, 'totalCabor']);
Route::get('/total-atlet',[AtletApiController::class, 'totalAtlet']);
Route::get('/total-pelatih',[PelatihApiController::class, 'totalPelatih']);
Route::get('/total-wasit',[CaborApiController::class, 'totalWasit']);

// atlets
Route::get('/atlet',[AtletApiController::class, 'allAtlet']);
Route::get('/profil-atlet/{id}',[AtletApiController::class, 'profilAtlet']);

// pelatih
Route::get('/pelatih',[PelatihApiController::class, 'allCoach']);
Route::get('/pelatih/{id}',[PelatihApiController::class, 'pelatihDetail']);


Route::get('/profil-pelatih/{id}',[CaborApiController::class, 'profilPelatih']);

// cabor event
Route::get('/cabor-event',[CaborApiController::class, 'getCaborEvent']);
Route::get('/cabor-event-detail/{id}', [CaborApiController::class, 'getPesertaEventByCabor']);
Route::get('/nama-cabor/{id}', [CaborApiController::class, 'getNamaCabor']);
Route::get('/atlet-event/{event}/{id}',[CaborApiController::class, 'getPesertaEvent']);


// nomor pertandingan pon
Route::get('/nomor-pertandingan',[NomorPertandinganApiController::class, 'getNomorPertandingans']);

Route::get('/top-ten-atlet', [AtletApiController::class, 'topTenAthlet']);
Route::get('/atlet-detail/{id}', [AtletApiController::class, 'showDetail']);
Route::get('/pofil-atlet/{id}', [AtletApiController::class, 'getProfilAtlet']);
Route::get('/pelatih-atlet/{id}', [AtletApiController::class, 'getPelatihAtlet']);
Route::get('/prestasi-atlet/{id}', [AtletApiController::class, 'getPrestasiAtlet']);
Route::get('/medali-atlet/{id}', [AtletApiController::class, 'getMedaliAtlet']);
Route::get('/atlet-count', [AtletApiController::class, 'getCountAtlthete']);

// event pon
Route::get('/atlet-peserta-event', [AtletApiController::class, 'getPesertaEvent']);

// pengurus koni
Route::get('/pengurus-koni',[PengurusKoniApiController::class, 'getPengurusKoni']);

Route::get('/nomor/{id}',[NomorPertandinganApiController::class, 'getNomorPertandingan']);
Route::get('/venue-event',[VenueEventApiController::class, 'getVenueEvent']);



Route::post('/login',[AuthenticationContrller::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    
    // get cabor
    Route::get('/cabor-event/list',[CaborEventApiController::class, 'getCaborPesertaEvent']);
    Route::get('/cabor-event/list2',[CaborEventApiController::class, 'getCaborPesertaEvent2']);

    // get nomor

    // detail cabor atau list atlet yg mengikuti event
    Route::get('/cabor-event/detail-cabor/{id}', [CaborEventApiController::class, 'getPesertaEventByCabor']);

    // detail atlet
    Route::get('/cabor-event/detail-atlet/{id}', [CaborEventApiController::class, 'showDetail']);

    // prestasi atlet
    Route::get('/prestasi/atlet/{id}',[PrestasiApiController::class, 'prestasiAtlet']);


    // cr hasil pertandingan
    Route::get('/hasil-pertandingan',[HasilPertandinganApiController::class, 'getHasilPertandingan']);
    Route::get('/hasil-pertandingan/{id}',[HasilPertandinganApiController::class, 'getHasilPertandinganByJadwal']);
    Route::post('/hasil-pertandingan',[HasilPertandinganApiController::class, 'create']);

    // get jadwal
    Route::get('/jadwal-pertandingan',[JadwalPertandinganApiController::class, 'getJadwalPertandingan']);
    // input jadwal
    Route::post('/jadwal-pertandingan',[JadwalPertandinganApiController::class, 'store']);
    // jadwal Detail
Route::get('/jadwal-pertandingan/{id}',[JadwalPertandinganApiController::class, 'getJadwalDetail']);
    Route::get('/jadwal-pertandingan/list-atlet/{id}',[JadwalPertandinganApiController::class, 'getJadwalDetailListAtlet']);

    // rekap medali
    Route::get('/medali',[MedaliApiController::class, 'getMedali']);
    Route::get('/medali/total',[MedaliApiController::class, 'getTotalMedali']);

    // lokasi pertandingan
    Route::get('/lokasi-pertandingan',[LokasiPertandinganApiController::class, 'getLokasiPertandingan']);

    // lokas penginapan
    Route::get('/penginapan',[PenginapanApiController::class, 'getPenginapan']);


    // jadwal keberangkatan dan kepulangan
    Route::get('/keberangkatan',[JadwalKeberangkatanApiController::class, 'getJadwalKeberangkatan']);


    // get pic
    Route::get('/pic-pb-pon-aceh',[PICEventApiController::class, 'getPICPBAceh']);
    Route::get('/pic-pb-pon-sumut',[PICEventApiController::class, 'getPICPBSumut']);
    Route::get('/pic-ofc-pon-aceh',[PICEventApiController::class, 'getPICOFCAceh']);
    Route::get('/pic-ofc-pon-sumut',[PICEventApiController::class, 'getPICOFCSumut']);
    
    Route::get('/me',[AuthenticationContrller::class, 'me']);
    Route::get('/logout',[AuthenticationContrller::class, 'logout']);
    });
