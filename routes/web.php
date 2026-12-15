<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        "title" => "home"
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "profile",
        "name" => "Aisha Ayusti",
        "nim" => "13242520043",
        "prodi" => "Teknologi Informasi",
        "gambar" => "images"
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        "title" => "contact"
    ]);
});

Route::get('/berita', [BeritaController::class, 'tampilBerita']);

Route::get('/berita/{slug}', [BeritaController::class, 'getBerita']);

Route::get('/mahasiswa',[MahasiswaController::class, 'index'])->name('mahasiswa');

Route::get('/tambahmahasiswa',[MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');

Route::post('/insertmahasiswa',[MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');

Route::get('/tampildata/{id}',[MahasiswaController::class, 'getMahasiswa'])->name('tampildata');

Route::post('/editmahasiswa/{id}',[MahasiswaController::class, 'editmahasiswa'])->name('editmahasiswa');

Route::get('/hapusdata/{id}',[MahasiswaController::class, 'hapusdata'])->name('hapusdata');