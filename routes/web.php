<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;

// Route dasar
Route::get('/', function () {
    return view('welcome');
});

// ===== ROUTING PROFIL =====

// 1. Basic routing dengan closure
Route::get('/profil', function () {
    return "Ini halaman profil menggunakan closure";
});

// 2. Routing ke controller
Route::get('/profil/index', [ProfilController::class, 'index']);

// 3. Routing dengan parameter
Route::get('/profil/{nama}', [ProfilController::class, 'show']);

// 4. Routing ke view dengan data
Route::get('/profil/detail/lengkap', [ProfilController::class, 'detail']);

// 5. Routing dengan multiple parameters
Route::get('/profil/mahasiswa/{nim}/{nama}', [ProfilController::class, 'mahasiswa']);

// 6. Routing dengan optional parameter
Route::get('/profil/angkatan/{tahun?}', [ProfilController::class, 'angkatan']);

// 7. Named routes
Route::get('/profil/biodata', [ProfilController::class, 'detail'])->name('profil.biodata');

// 8. Route verb (POST, PUT, DELETE)
Route::post('/profil/update', function () {
    return "Update profil menggunakan POST";
});

// 9. Route view (langsung ke view tanpa controller)
Route::view('/profil/about', 'profil.about');

// 10. Route group dengan prefix
Route::prefix('profil')->group(function () {
    Route::get('/settings', function () {
        return "Halaman Settings Profil";
    });
    
    Route::get('/photos', function () {
        return "Halaman Foto Profil";
    });
});