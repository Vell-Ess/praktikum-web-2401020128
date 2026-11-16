
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Menampilkan daftar buku
Route::get('/buku', [BukuController::class, 'index']);

// Menampilkan detail buku
Route::get('/buku/{kode}', [BukuController::class, 'show']);
