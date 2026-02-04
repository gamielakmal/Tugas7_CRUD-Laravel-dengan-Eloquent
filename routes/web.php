<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\BlogController;

use App\Http\Controllers\PerpustakaanController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PinjamController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello World';
});

Route::get('/belajar', function () {
    echo '<h1>Hello World</h1>';
    echo '<p>Sedang belajar Laravel</p>';
});

Route::get('/siswa/rpl/gamiel', function () {
    echo '<h2 style="text-align: center"><u>Welcome Gamiel</u></h2>';
});

Route::get('/guru/{nama}', [GuruController::class,'gurutampil']);
Route::get('/formulir', [GuruController::class,'formulir']);
Route::post('/formulir/proses', [GuruController::class,'proses']);

// route blog 
Route::get('/blog', [BlogController::class,'home']);
Route::get('/blog/tentang', [BlogController::class,'tentang']); 
Route::get('/blog/kontak', [BlogController::class,'kontak']);

// awal laravel web
Route::get('/perpustakaan', [PerpustakaanController::class,'perpustakaan']);
Route::get('/', function () {return view('index');});

// awal route Siswa
Route::get('/siswa', [SiswaController::class,'siswatampil']);
Route::get('/siswa/siswatambah', [SiswaController::class,'tambah']);
Route::post('/siswa/siswatambah_aksi', [SiswaController::class,'aksi']);
Route::get('/siswa/edit/{id}',[SiswaController::class,'edit']);
Route::post('/siswa/update',[SiswaController::class,'update']);
Route::get('/siswa/hapus/{id}',[SiswaController::class,'hapus']);

// awal route Penerbit
Route::get('/penerbit', [PenerbitController::class,'penerbittampil']);
Route::get('/penerbit/penerbittambah', [PenerbitController::class, 'tambah']);
Route::post('/penerbit/penerbittambah_aksi', [PenerbitController::class, 'aksi']);
Route::get('/penerbit/edit/{id}',[PenerbitController::class,'edit']);
Route::post('/penerbit/update',[PenerbitController::class,'update']);
Route::get('/penerbit/hapus/{id}',[PenerbitController::class,'hapus']);

// awal route petugas
Route::get('/petugas', [PetugasController::class,'petugastampil']);
Route::get('/petugas/petugastambah', [PetugasController::class, 'tambah']);
Route::post('/petugas/petugastambah_aksi', [PetugasController::class, 'aksi']);
Route::get('/petugas/edit/{id}',[PetugasController::class,'edit']);
Route::post('/petugas/update',[PetugasController::class,'update']);
Route::get('/petugas/hapus/{id}',[PetugasController::class,'hapus']);

// awal route penulis
Route::get('/penulis', [PenulisController::class,'penulistampil']);
Route::get('/penulis/penulistambah', [PenulisController::class, 'tambah']);
Route::post('/penulis/penulistambah_aksi', [PenulisController::class, 'aksi']);
Route::get('/penulis/edit/{id}',[PenulisController::class,'edit']);
Route::post('/penulis/update',[PenulisController::class,'update']);
Route::get('/penulis/hapus/{id}',[PenulisController::class,'hapus']);

// awal route buku
Route::get('/buku', [BukuController::class,'bukutampil']);
Route::get('/buku/bukutambah', [BukuController::class, 'tambah']);
Route::post('/buku/bukutambah_aksi', [BukuController::class, 'aksi']);
Route::get('/buku/edit/{id}',[BukuController::class,'edit']);
Route::post('/buku/update',[BukuController::class,'update']);
Route::get('/buku/hapus/{id}',[BukuController::class,'hapus']);

// awal route pinjam
Route::get('/pinjam', [PinjamController::class,'pinjamtampil']);
Route::get('/pinjam/pinjamtambah', [PinjamController::class, 'tambah']);
Route::post('/pinjam/pinjamtambah_aksi', [PinjamController::class, 'aksi']);
Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit']);
Route::post('/pinjam/update',[PinjamController::class,'update']);
Route::get('/pinjam/hapus/{id}',[PinjamController::class,'hapus']);