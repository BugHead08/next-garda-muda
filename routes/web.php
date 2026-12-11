<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'about')->name('home');
Route::view('/about', 'about')->name('about');

Route::prefix('organisasi')->name('organisasi.')->controller(OrganisasiController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/events', 'events')->name('events');
    Route::match(['get', 'post'], '/api', 'handleAction')->name('api');
});

Route::controller(PendaftaranController::class)->group(function () {
    Route::get('/pendaftaran', 'index')->name('pendaftaran.index');
    Route::post('/proses-daftar', 'store')->name('pendaftaran.store');
});

Route::prefix('admin')->name('admin.')->controller(AdminAuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.submit');
});

Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::match(['get', 'post'], '/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::post('/events', [AdminController::class, 'storeEvent'])->name('events.store');
    Route::delete('/events/{id}', [AdminController::class, 'destroyEvent'])
        ->whereNumber('id')
        ->name('events.destroy');

    Route::post('/status/toggle', [AdminController::class, 'toggleStatus'])->name('status.toggle');
    Route::delete('/data', [AdminController::class, 'destroy'])->name('destroy');
});