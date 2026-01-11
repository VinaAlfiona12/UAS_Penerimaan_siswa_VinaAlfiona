<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\CalonSiswaController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\NilaiSeleksiController;
use App\Http\Controllers\PendaftaranController;


Route::get('/', function () {
    return view('frontend');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::resource('pengguna', PenggunaController::class);
    Route::resource('calon_siswa', CalonSiswaController::class);
    Route::resource('berkas', BerkasController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('pendaftaran', PendaftaranController::class);
    
    Route::resource('nilai_seleksi', NilaiSeleksiController::class);
    

   

});