<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AktivitasController; 

use App\Http\Controllers\Beranda;
use App\Http\Controllers\DataDiri;
use App\Http\Controllers\Kontak;

Route::get('/', [Beranda::class, 'index'])->name('beranda');
Route::get('/datadiri', [DataDiri::class, 'index'])->name('datadiri');
Route::resource('aktivitas', AktivitasController::class)->names([
    'index'   => 'aktivitas',
    'create'  => 'aktivitas.create',
    'store'   => 'aktivitas.store',
    'show'    => 'aktivitas.show', 
    'edit'    => 'aktivitas.edit',
    'update'  => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy',
]);
Route::get('/kontak', [Kontak::class, 'index'])->name('kontak');
Route::post('/kontak.kirim', [Kontak::class, 'kirim'])->name('kontak.kirim');


Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    
    Route::middleware(['auth', 'admin'])->group(function () {
        
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        
    });
});
