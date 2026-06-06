<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// === RUTE HALAMAN BERANDA ===
Route::get('/', function () {
    return view('welcome'); 
});

// === RUTE AUTENTIKASI (Login & Register) ===
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::get('/register', [AuthController::class, 'registerView'])->name('register'); 
Route::post('/login/firebase', [AuthController::class, 'verifyFirebaseToken']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// === RUTE AKUN PENGGUNA (Wajib Login) ===
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});

Route::get('/edit-profile', function () {
    return view('edit-profile');
})->middleware('auth');

// === GRUP RUTE UNTUK MATERI PEMBELAJARAN ===
Route::prefix('belajar')->group(function () {
    
    // Rute HTML
    Route::get('/html', fn() => view('tutorials.html.intro'));
    Route::get('/html/attributes', fn() => view('tutorials.html.attributes'));
    // (Tambahkan rute html/elements di sini nanti)

    // Rute CSS
    Route::get('/css', fn() => view('tutorials.css.intro'));
    Route::get('/css/selectors', fn() => view('tutorials.css.selectors'));

    // Rute JavaScript
    Route::get('/javascript', fn() => view('tutorials.javascript.intro'));
    Route::get('/javascript/datatypes', fn() => view('tutorials.javascript.datatypes'));
    Route::get('/javascript/functions', fn() => view('tutorials.javascript.functions'));

    // Rute PHP
    Route::get('/php', fn() => view('tutorials.php.intro'));
    Route::get('/php/variables', fn() => view('tutorials.php.variables'));

    // Rute React
    Route::get('/react', fn() => view('tutorials.react.intro'));
    Route::get('/react/components', fn() => view('tutorials.react.components'));
    
    // Rute Python
    Route::get('/python', fn() => view('tutorials.python.intro'));
    Route::get('/python/datatypes', fn() => view('tutorials.python.datatypes'));
    
});