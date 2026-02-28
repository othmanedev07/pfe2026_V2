<?php

use App\Http\Controllers\LavageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Servivescontroller;
use App\Http\Controllers\reservationcontroller;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/inscription', [LavageController::class, 'form_inscription']);
Route::post('/inscription', [LavageController::class, 'do_inscription']);

Route::get('/login', [LavageController::class, 'login'])->name('login');
Route::post('/login', [LavageController::class, 'do_login'])->name('do.login');

Route::get('/page2', function () {
        return view('page2');
    })->middleware('auth')->name('page2');


Route::middleware('auth')->group(function () {
   
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get("/services",[Servivescontroller::class,"index"])->name("services.service");


Route::get('/reservation/{id}', [reservationController::class, 'reserves']);
Route::post('/reservation/store', [reservationcontroller::class, 'store'])->name('reservation.store');


require __DIR__ . '/auth.php';
