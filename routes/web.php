<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PengurusKoniController;
use App\Http\Controllers\AtletController;
use App\Http\Controllers\CaborController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\PengurusProvinsiCaborController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\WasitController;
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

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function(){
    Route::get('/', [HomeController::class, 'show'])->name('home');
    Route::get('/about', [AboutController::class, 'show'])->name('about');

    Route::get('/admin', [PengurusKoniController::class, 'show'])->name('admin');
    Route::post('/admin', [PengurusKoniController::class, 'store'])->name('admin.store');
    Route::delete('/admin/{id}', [PengurusKoniController::class, 'destroy'])->name('admin.destroy');


    Route::get('/athlete', [AtletController::class, 'show'])->name('athlete');


    Route::get('/event', [EventController::class, 'show'])->name('event');


    Route::get('/venue', [VenueController::class, 'show'])->name('venue');


    Route::get('/coach', [PelatihController::class, 'show'])->name('coach');

    Route::get('/sports-admin', [PengurusProvinsiCaborController::class, 'show'])->name('sports-admin');

    Route::get('/referee', [WasitController::class, 'show'])->name('referee');

    Route::get('/sports', [CaborController::class, 'show'])->name('sports');

});
