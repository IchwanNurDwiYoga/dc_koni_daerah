<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PengurusKoniController;
use App\Http\Controllers\AtletController;
use App\Http\Controllers\CaborController;
use App\Http\Controllers\CaborPesertaController;
use App\Http\Controllers\DiklatController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FasePertandinganController;
use App\Http\Controllers\HasilPertandinganController;
use App\Http\Controllers\JadwalKeberangkatanCaborController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Http\Controllers\NomorPertandinganController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\PembinaanController;
use App\Http\Controllers\PengurusProvinsiCaborController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\SarprasController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\WasitController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JenisEventController;
use App\Http\Controllers\laporan\LaporanKesehatanController;
use App\Http\Controllers\LinkLaporanPemeriksaanFisikController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\LokasiPertandinganController;
use App\Http\Controllers\MediaclCheckUpController;
use App\Http\Controllers\MedicalCheckUpController;
use App\Http\Controllers\MonevFisikAtletController;
use App\Http\Controllers\OfficialController;
use App\Http\Controllers\PemeriksaanFisikController;
use App\Http\Controllers\PenginapanController;
use App\Http\Controllers\PesertaEventController;
use App\Http\Controllers\RekapDataAtletPelatihCaborController;
use App\Http\Controllers\RekapMedaliController;
use App\Http\Controllers\SatlakController;
use App\Http\Controllers\VenueEventController;
use App\Models\Atlet;
use App\Models\JadwalPertandingan;
use App\Models\MonevFisikAtlet;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/nama-depan',[AtletController::class, 'namaDepan']);

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'authorize.route'])->group(function () {
    Route::get('/', [HomeController::class, 'show'])->name('home');
    Route::get('/about', [AboutController::class, 'show'])->name('about');

    Route::get('/admin', [PengurusKoniController::class, 'show'])->name('admin');
    Route::post('/admin', [PengurusKoniController::class, 'store'])->name('admin.store');
    Route::put('/admin/{id}', [PengurusKoniController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{id}', [PengurusKoniController::class, 'destroy'])->name('admin.destroy');
    Route::delete('/admin', [PengurusKoniController::class, 'destroySelected'])->name('admin.destroySelected');
    Route::delete('/trunc/admin', [PengurusKoniController::class, 'destroyAll'])->name('admin.destroyAll');

    Route::get('/athlete', [AtletController::class, 'show'])->name('athlete');
    Route::get('/athlete-non-koni', [AtletController::class, 'showAtletNonKoni'])->name('athlete.nonKoni');
    Route::post('/athlete', [AtletController::class, 'store'])->name('athlete.store');
    Route::put('/athlete/{id}', [AtletController::class, 'update'])->name('athlete.update');
    Route::delete('/athlete/{id}', [AtletController::class, 'destroy'])->name('athlete.destroy');
    Route::delete('/athlete', [AtletController::class, 'destroySelected'])->name('athlete.destroySelected');
    Route::delete('/trunc/athlete', [AtletController::class, 'destroyAll'])->name('athlete.destroyAll');
    Route::get('/athlete/search/', [AtletController::class, 'search'])->name('athlete.search');
    Route::get('/athlete/detail/{id}', [AtletController::class, 'showDetail'])->name('athlete.showDetail');
    Route::put('/athlete/status-update/{id}', [AtletController::class, 'statusUpdate'])->name('athlete.statusUpdate');

    Route::get('/physical-check', [PemeriksaanFisikController::class, 'show'])->name('physicalCheck');
    Route::post('/physical-check', [PemeriksaanFisikController::class, 'store'])->name('physicalCheck.store');
    Route::delete('/physical-check/{id}', [PemeriksaanFisikController::class, 'destroy'])->name('physicalCheck.destroy');
    Route::get('/physical-check/download/{file}', [PemeriksaanFisikController::class, 'downloadFile'])->name('physicalCheck.download');
    Route::post('/physical-check/add-link', [LinkLaporanPemeriksaanFisikController::class, 'create'])->name('physicalCheck.addLink');
    Route::put('/physical-check/update-link/{id}', [LinkLaporanPemeriksaanFisikController::class, 'update'])->name('physicalCheck.updateLink');
    Route::delete('/physical-check/delete-link/{id}', [LinkLaporanPemeriksaanFisikController::class, 'destroy'])->name('physicalCheck.deleteLink');

    Route::get('/jenis-event', [JenisEventController::class, 'show'])->name('jenisEvent');
    Route::post('/jenis-event', [JenisEventController::class, 'store'])->name('jenisEvent.store');
    Route::put('/jenis-event/{id}', [JenisEventController::class, 'update'])->name('jenisEvent.update');
    Route::delete('/jenis-event/{id}', [JenisEventController::class, 'destroy'])->name('jenisEvent.destroy');
    Route::delete('/jenis-event', [JenisEventController::class, 'destroySelected'])->name('jenisEvent.destroySelected');
    Route::delete('/trunc/jenis-event', [JenisEventController::class, 'destroyAll'])->name('jenisEvent.destroyAll');

    // Route::get('/official', [OfficialController::class, 'show'])->name('official');

    Route::get('/event', [EventController::class, 'show'])->name('event');
    Route::post('/event', [EventController::class, 'store'])->name('event.store');
    Route::put('/event/{id}', [EventController::class, 'update'])->name('event.update');
    Route::delete('/event/{id}', [EventController::class, 'destroy'])->name('event.destroy');
    Route::delete('/event', [EventController::class, 'destroySelected'])->name('event.destroySelected');
    Route::delete('/trunc/event', [EventController::class, 'destroyAll'])->name('event.destroyAll');
    Route::get('/event/detail/{id}', [EventController::class, 'showDetail'])->name('Event.showDetail');

    Route::get('/peserta-event', [PesertaEventController::class, 'show'])->name('pesertaEvent');
    Route::get('/peserta-event-cabor/{id}', [PesertaEventController::class, 'pesertaEventByCabor'])->name('pesertaEventByCabor');
    Route::post('/peserta-event', [PesertaEventController::class, 'store'])->name('pesertaEvent.store');
    Route::put('/peserta-event/{id}', [PesertaEventController::class, 'update'])->name('pesertaEvent.update');
    Route::delete('/peserta-event/{id}', [PesertaEventController::class, 'destroy'])->name('pesertaEvent.destroy');
    Route::delete('/peserta-event', [PesertaEventController::class, 'destroySelected'])->name('pesertaEvent.destroySelected');
    Route::delete('/trunc/peserta-event', [PesertaEventController::class, 'destroyAll'])->name('pesertaEvent.destroyAll');
    Route::get('/peserta-event/detail/{id}', [PesertaEventController::class, 'showDetail'])->name('pesertaEvent.showDetail');
    Route::get('/peserta-event/{event}/{cabor}', [PesertaEventController::class, 'getPesertaEventByEventCabor'])->name('pesertaEvent.getPesertaEventByEventCabor');

    Route::get('/venue', [VenueController::class, 'show'])->name('venue');
    Route::post('/venue', [VenueController::class, 'store'])->name('venue.store');
    Route::put('/venue/{id}', [VenueController::class, 'update'])->name('venue.update');
    Route::delete('/venue/{id}', [VenueController::class, 'destroy'])->name('venue.destroy');
    Route::delete('/venue', [VenueController::class, 'destroySelected'])->name('venue.destroySelected');
    Route::delete('/trunc/venue', [VenueController::class, 'destroyAll'])->name('venue.destroyAll');

    Route::get('/coach', [PelatihController::class, 'show'])->name('coach');
    Route::post('/coach', [PelatihController::class, 'store'])->name('coach.store');
    Route::put('/coach/{id}', [PelatihController::class, 'update'])->name('coach.update');
    Route::get('/getCoach/{caborId}', [PrestasiController::class, 'getCoach'])->name('getCoach');
    Route::delete('/coach/{id}', [PelatihController::class, 'destroy'])->name('coach.destroy');
    Route::delete('/coach', [PelatihController::class, 'destroySelected'])->name('coach.destroySelected');
    Route::delete('/trunc/coach', [PelatihController::class, 'destroyAll'])->name('coach.destroyAll');
    Route::get('/coach/detail/{id}', [PelatihController::class, 'showDetail'])->name('coach.showDetail');
    Route::put('/coach/update-status/{id}', [PelatihController::class, 'updateStatus'])->name('coach.updateStatus');

    Route::get('/sports-admin', [PengurusProvinsiCaborController::class, 'show'])->name('sports-admin');
    Route::post('/sports-admin', [PengurusProvinsiCaborController::class, 'store'])->name('sports-admin.store');
    Route::put('/sports-admin/{id}', [PengurusProvinsiCaborController::class, 'update'])->name('sports-admin.update');
    Route::delete('/sports-admin/{id}', [PengurusProvinsiCaborController::class, 'destroy'])->name('sports-admin.destroy');
    Route::delete('/sports-admin', [PengurusProvinsiCaborController::class, 'destroySelected'])->name('sports-admin.destroySelected');
    Route::delete('/trunc/sports-admin', [PengurusProvinsiCaborController::class, 'destroyAll'])->name('sports-admin.destroyAll');

    Route::get('/referee', [WasitController::class, 'show'])->name('referee');
    Route::post('/referee', [WasitController::class, 'store'])->name('referee.store');
    Route::get('/refereeByCabor/{cabor_id}', [WasitController::class, 'refereeByCabor'])->name('referee.byCabor');
    Route::put('/referee/{id}', [WasitController::class, 'update'])->name('referee.update');
    Route::delete('/referee/{id}', [WasitController::class, 'destroy'])->name('referee.destroy');
    Route::delete('/referee', [WasitController::class, 'destroySelected'])->name('referee.destroySelected');
    Route::delete('/trunc/referee', [WasitController::class, 'destroyAll'])->name('referee.destroyAll');

    Route::get('/sports', [CaborController::class, 'show'])->name('sports');
    Route::get('/sports/detail/{id}', [CaborController::class, 'sportsDetail'])->name('sports.detail');
    Route::post('/sports', [CaborController::class, 'store'])->name('sports.store');
    Route::put('/sports/{id}', [CaborController::class, 'update'])->name('sports.update');
    Route::delete('/sports/{id}', [CaborController::class, 'destroy'])->name('sports.destroy');
    Route::delete('/sports', [CaborController::class, 'destroySelected'])->name('sports.destroySelected');
    Route::delete('/trunc/sports', [CaborController::class, 'destroyAll'])->name('sports.destroyAll');
    Route::get('/sports/download/{file}', [CaborController::class, 'downloadFile'])->name('sports.download');

    Route::get('/sports-participant', [CaborPesertaController::class, 'show'])->name('sportsParticipant');
    Route::get('/sports-participant/{id}', [CaborPesertaController::class, 'sportDetail'])->name('sportsParticipant.detail');
    Route::post('/sports-participant', [CaborPesertaController::class, 'store'])->name('sportsParticipant.store');
    Route::delete('/sports-participant/{id}', [CaborPesertaController::class, 'destroy'])->name('sportsParticipant.destroy');
    Route::delete('/sports-participant', [CaborPesertaController::class, 'destroySelected'])->name('sportsParticipant.destroySelected');
    Route::delete('/trunc/sports-participant', [CaborPesertaController::class, 'destroyAll'])->name('sportsParticipant.destroyAll');

    Route::get('/achievement', [PrestasiController::class, 'show'])->name('achievement');
    Route::post('/achievement', [PrestasiController::class, 'store'])->name('achievement.store');
    Route::put('/achievement/{id}', [PrestasiController::class, 'update'])->name('achievement.update');
    Route::delete('/achievement/{id}', [PrestasiController::class, 'destroy'])->name('achievement.destroy');
    Route::delete('/achievement', [PrestasiController::class, 'destroySelected'])->name('achievement.destroySelected');
    Route::delete('/trunc/achievement', [PrestasiController::class, 'destroyAll'])->name('achievement.destroyAll');
    Route::get('/getNomorPertandingan/{eventId}/{caborId}', [PrestasiController::class, 'getNomorPertandingan'])->name('getNomorPertandingan');
    Route::get('/getAtletAwarded/{atlet_id}', [PrestasiController::class, 'getAtletAwarded'])->name('getAtletAwarded');
    Route::get('/getAtlet/{caborId}', [PrestasiController::class, 'getAtlet'])->name('getAtlet');
    Route::get('/getCoachAwarded/{id}', [PrestasiController::class, 'getCoachAwarded'])->name('getCoachAwarded');
    Route::get('/getAtletByCabor/{caborId}', [PrestasiController::class, 'getAtletByCabor'])->name('getAtletByCabor');
    Route::put('/achievement/verify/{id}', [PrestasiController::class, 'verify'])->name('achievement.verify');

    Route::get('/facility', [SarprasController::class, 'show'])->name('facility');
    Route::post('/facility', [SarprasController::class, 'store'])->name('facility.store');
    Route::put('/facility/{id}', [SarprasController::class, 'update'])->name('facility.update');
    Route::delete('/facility/{id}', [SarprasController::class, 'destroy'])->name('facility.destroy');
    Route::delete('/facility', [SarprasController::class, 'destroySelected'])->name('facility.destroySelected');
    Route::delete('/trunc/facility', [SarprasController::class, 'destroyAll'])->name('facility.destroyAll');

    Route::get('/setEvent/{id}', [HomeController::class, 'getTotalMedali'])->name('setEvent');
    Route::get('/getTopFive/{id}', [HomeController::class, 'getTopFive'])->name('getTopFive');
    Route::get('/getTopFiveRecent/', [HomeController::class, 'getTopFiveRecent'])->name('getTopFiveRecent');
    Route::get('/getTotalPembinaanPerCabor/{id}', [HomeController::class, 'getTotalPembinaanPerCabor'])->name('getTotalPembinaanPerCabor');

    Route::get('/match', [NomorPertandinganController::class, 'show'])->name('match');
    Route::post('/match', [NomorPertandinganController::class, 'store'])->name('match.store');
    Route::put('/match/{id}', [NomorPertandinganController::class, 'update'])->name('match.update');
    Route::delete('/match/{id}', [NomorPertandinganController::class, 'destroy'])->name('match.destroy');
    Route::delete('/match', [NomorPertandinganController::class, 'destroySelected'])->name('match.destroySelected');
    Route::delete('/trunc/match', [NomorPertandinganController::class, 'destroyAll'])->name('match.destroyAll');

    Route::get('/phase', [FasePertandinganController::class, 'show'])->name('phase');
    Route::post('/phase', [FasePertandinganController::class, 'store'])->name('phase.store');
    Route::put('/phase/{id}', [FasePertandinganController::class, 'update'])->name('phase.update');
    Route::delete('/phase/{id}', [FasePertandinganController::class, 'destroy'])->name('phase.destroy');
    Route::delete('/phase', [FasePertandinganController::class, 'destroySelected'])->name('phase.destroySelected');
    Route::delete('/trunc/phase', [FasePertandinganController::class, 'destroyAll'])->name('phase.destroyAll');

    Route::get('/training', [DiklatController::class, 'show'])->name('training');
    Route::post('/training', [DiklatController::class, 'store'])->name('training.store');
    Route::post('/training/atlet', [DiklatController::class, 'storeTrainingAtlet'])->name('training.storeAtlet');
    Route::put('/training/{id}', [DiklatController::class, 'update'])->name('training.update');
    Route::delete('/training/{id}', [DiklatController::class, 'destroy'])->name('training.destroy');
    Route::delete('/training', [DiklatController::class, 'destroySelected'])->name('training.destroySelected');
    Route::delete('/trunc/training', [DiklatController::class, 'destroyAll'])->name('training.destroyAll');

    Route::get('/fund', [PembinaanController::class, 'show'])->name('fund');
    Route::post('/fund', [PembinaanController::class, 'store'])->name('fund.store');
    Route::post('/fund/atlet', [PembinaanController::class, 'storeFundAtlet'])->name('fund.storeAtlet');
    Route::put('/fund/{id}', [PembinaanController::class, 'update'])->name('fund.update');
    Route::delete('/fund/{id}', [PembinaanController::class, 'destroy'])->name('fund.destroy');
    Route::delete('/fund', [PembinaanController::class, 'destroySelected'])->name('fund.destroySelected');
    Route::delete('/trunc/fund', [PembinaanController::class, 'destroyAll'])->name('fund.destroyAll');

    Route::get('/profile', [ProfilController::class, 'show'])->name('profile.show');
    Route::get('/profile/async-search', [ProfilController::class, 'asyncSearch'])->name('profile.async-search');
    Route::get('/profile/{id}', [ProfilController::class, 'showById'])->name('profile.showById');
    Route::put('/profile/update-password/{id}', [ProfilController::class, 'updatePasswordByUser'])->name('profile.updatePasswordByUser');
    Route::post('/profile', [ProfilController::class, 'store'])->name('profile.store');
    Route::put('/profile/{id}', [ProfilController::class, 'update'])->name('profile.update');
    Route::delete('/profile/{id}', [ProfilController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/profile', [ProfilController::class, 'destroySelected'])->name('profile.destroySelected');
    Route::delete('/trunc/profile', [ProfilController::class, 'destroyAll'])->name('profile.destroyAll');

    Route::get('/satlak', [SatlakController::class, 'show'])->name('satlak');
    Route::post('/satlak', [SatlakController::class, 'store'])->name('satlak.store');
    Route::delete('/satlak/{id}', [SatlakController::class, 'destroy'])->name('satlak.destroy');
    Route::delete('/satlak', [SatlakController::class, 'destroySelected'])->name('satlak.destroySelected');
    Route::delete('/trunc/satlak', [SatlakController::class, 'destroyAll'])->name('satlak.destroyAll');

    Route::get('/users', [UserController::class, 'show'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/users', [UserController::class, 'destroySelected'])->name('users.destroySelected');

    Route::get('/getAsesmenAwalMedis/{nik}', [MediaclCheckUpController::class, 'getAsesmenAwalMedis'])->name('mcu.getAsesmenAwalMedis');
    Route::get('/getMCUResult/{id}', [MediaclCheckUpController::class, 'getMCUResult'])->name('mcu.result');

    Route::get('/mcu/atlet/{id}/blanko', [MedicalCheckUpController::class, 'getBlankoMCUAtlet'])->name('mcu.bankoAtlet');

    Route::get('/laporan-kesehatan', [LaporanKesehatanController::class, 'index'])->name('laporan.kesehatan');

    Route::get('/log-activities', [LogActivityController::class, 'show'])->name('activityLog');

    Route::get('/rekap-cabor', [RekapDataAtletPelatihCaborController::class, 'index'])->name('rekapDataCabor');

    Route::get('/monev-fisik',[MonevFisikAtletController::class, 'index'])->name('monevFisikAtlet');
    Route::post('/monev-fisik',[MonevFisikAtletController::class, 'store'])->name('monevFisikAtlet.store');
    Route::put('/monev-fisik/{id}',[MonevFisikAtletController::class, 'update'])->name('monevFisikAtlet.update');
    Route::delete('/monev-fisik/{id}',[MonevFisikAtletController::class, 'destroy'])->name('monevFisikAtlet.delete');
    Route::get('/monev-fisik/getAtlet/{caborId}',[MonevFisikAtletController::class, 'getAtletCabor'])->name('monevFisikAtlet.getAtletCabor');
    Route::get('/monev-fisik/getAtletDetail/{id}',[MonevFisikAtletController::class, 'getAtletDetail'])->name('monevFisikAtlet.getAtletDetail');

    Route::get('/venue-event',[VenueEventController::class, 'show'])->name('venueEvent');
    Route::post('/venue-event',[VenueEventController::class, 'store'])->name('venueEvent.store');
    Route::delete('/venue-event/{id}',[VenueEventController::class, 'destroy'])->name('venueEvent.delete');
    Route::get('/venue-event/{id}',[VenueEventController::class, 'getVenueEvent'])->name('venueEvent.getVenueEvent');

    Route::get('/jadwal-pertandingan',[JadwalPertandinganController::class, 'show'])->name('jadwalPertandingan');
    Route::post('/jadwal-pertandingan',[JadwalPertandinganController::class, 'store'])->name('jadwalPertandingan.store');
    Route::put('/jadwal-pertandingan/{id}',[JadwalPertandinganController::class, 'update'])->name('jadwalPertandingan.update');
    Route::put('/jadwal-pertandingan/update-atlet/{id}',[JadwalPertandinganController::class, 'updateAtlet'])->name('jadwalPertandingan.updateAtlet');
    Route::delete('/jadwal-pertandingan/{id}',[JadwalPertandinganController::class, 'destroy'])->name('jadwalPertandingan.destroy');

    Route::get('/jadwal-keberangkatan',[JadwalKeberangkatanCaborController::class, 'show'])->name('jadwalKeberangkatan');
    Route::post('/jadwal-keberangkatan',[JadwalKeberangkatanCaborController::class, 'store'])->name('jadwalKeberangkatan.store');
    Route::put('/jadwal-keberangkatan/{id}',[JadwalKeberangkatanCaborController::class, 'update'])->name('jadwalKeberangkatan.update');
    Route::delete('/jadwal-keberangkatan/{id}',[JadwalKeberangkatanCaborController::class, 'destroy'])->name('jadwalKeberangkatan.delete');

    Route::get('/penginapan',[PenginapanController::class,  'show'])->name('penginapan');
    Route::post('/penginapan',[PenginapanController::class, 'store'])->name('penginapan.create');
    Route::put('/penginapan/{id}',[PenginapanController::class, 'update'])->name('penginapan.update');
    Route::delete('/penginapan/{id}',[PenginapanController::class, 'destroy'])->name('penginapan.destroy');

    Route::get('/lokasi-pertandingan',[LokasiPertandinganController::class, 'show'])->name('lokasiPertandingan');
    Route::post('/lokasi-pertandingan',[LokasiPertandinganController::class, 'store'])->name('lokasiPertandingan.create');
    Route::put('/lokasi-pertandingan/{id}',[LokasiPertandinganController::class, 'update'])->name('lokasiPertandingan.update');
    Route::delete('/lokasi-pertandingan/{id}',[LokasiPertandinganController::class, 'destroy'])->name('lokasiPertandingan.destroy');

    Route::get('/hasil-pertandingan',[HasilPertandinganController::class, 'showRekap'])->name('hasilPertandingan');
    Route::post('/hasil-pertandingan',[HasilPertandinganController::class, 'store'])->name('hasilPertandingan.store');
    Route::get('/hasil-pertandingan/{id}',[HasilPertandinganController::class, 'show'])->name('hasilPertandingan.show');
    Route::put('/hasil-pertandingan/{id}',[HasilPertandinganController::class, 'update'])->name('hasilPertandingan.update');
    Route::delete('/hasil-pertandingan/{id}',[HasilPertandinganController::class, 'destroy'])->name('hasilPertandingan.destroy');

    Route::get('/rekap-medali',[RekapMedaliController::class, 'show'])->name('rekapMedali');
    Route::get('/rekap-medali/event/{id}',[RekapMedaliController::class, 'rekapByEvent'])->name('rekapMedali.rekapByEvent');
    Route::get('/rekap-medali/event/total/{id}',[RekapMedaliController::class, 'totalMedalByEvent'])->name('rekapMedali.totalByEvent');
    Route::get('/rekap-medali/event/target/{id}',[RekapMedaliController::class, 'targetMedali'])->name('rekapMedali.targetMedali');
    Route::get('/rekap-medali/event/target-by-cabor/{id}',[RekapMedaliController::class, 'targetByCabor'])->name('rekapMedali.targetByCabor');
    Route::put('/rekap-medali/event/target-by-cabor/add-medal/{id}',[RekapMedaliController::class, 'targetByCaborAddMedal'])->name('rekapMedali.targetByCaborAddMedal');
    Route::put('/rekap-medali/event/target-by-cabor/remove-medal/{id}',[RekapMedaliController::class, 'targetByCaborRemoveMedal'])->name('rekapMedali.targetByCaborRemoveMedal');
    Route::get('/rekap-medali/event/target-by-tim-ahli/{id}',[RekapMedaliController::class, 'targetByTimAhli'])->name('rekapMedali.targetByTimAhli');
    Route::put('/rekap-medali/event/target-by-tim-ahli/add-medal/{id}',[RekapMedaliController::class, 'targetByTimAhliAddMedal'])->name('rekapMedali.targetByTimAhliAddMedal');
    Route::put('/rekap-medali/event/target-by-tim-ahli/remove-medal/{id}',[RekapMedaliController::class, 'targetByTimAhliRemoveMedal'])->name('rekapMedali.targetByTimAhliRemoveMedal');

    Route::delete('/trunc/users', [UserController::class, 'destroyAll'])->name('users.destroyAll');
    Route::post('/role-permission/assign-user2roles', [RolePermissionController::class, 'assignUser2Roles'])->name('role-permission.assignUser2Roles');
    Route::post('/role-permission/assign-permissoin2roles', [RolePermissionController::class, 'assignPermission2Roles'])->name('role-permission.assignPermission2Roles');
});

Route::middleware(['auth'])->prefix('secret')->name('secret.')->group(function () {
    Route::get('/force-create', [RolePermissionController::class, 'forceCreate'])->name('forceCreate');
    Route::get('/assign-user2roles', [RolePermissionController::class, 'assignUser2Roles'])->name('assignUser2Roles');
    Route::get('/assign-permission2roles', [RolePermissionController::class, 'assignPermission2Roles'])->name('assignPermission2Roles');
});
