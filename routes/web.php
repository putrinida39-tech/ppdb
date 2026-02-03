<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/siswa/rpl/siti', function (){
//     echo '<h3 style="text-align: left"><i>Hai siti</i><h3>';
// });
// Route::get('/siswa/{nama}', function ($nama){
//     return "menampilkan data siswa bernama $nama";
// });
// Route::get('/buah/{nama}/{warna}', function ($nama,$warna){
//     return "buah ini bernama $nama memiliki warna $warna";
// });

// Route::get('/nama/{nama}/{jurusan}/{makanan}', function ($nama, $jurusan, $makanan){
//    return "hai perkenalkan nama saya $nama, jurusan saya $jurusan, dan makanan favorit saya $makanan";
// });
// Route::get('/produk', function(){
//     echo '<h3 style="text-aign: left"><i>Selamat datang di toko kami<i><h3>';
// });

// Route::get('/produk/{nama}', function($nama){
//     return "saya memilih produk  $nama";
// });

// Route::get('/produk/{jenis}/{produk}', function($jenis,$produk){
//     return "saya ingin  konsultasi jenis kulit saya  yang $jenis,cocoknya pakai $produk apa?"; 
// });

// Route::get('/', function(){
//     echo '<h3 style="text-align: left"><i>Selamat Datang di Aplikasi Laravel Saya<i><h3>';

// });

// Route::get('/profil/{nama?}/{sekolah?}', function ($nama = null, $sekolah = null) {
//     return "
//     Nama : $nama <br>
//     Kelas : X RPL <br>
//     Sekolah : $sekolah
//     ";
// });

// Route::get('/siswa/{nama}', function($nama){
//     return "Halo Selamat Datang $nama";
// });

// Route::get('/kelas/{kelas}/{jurusan}', function($kelas,$jurusan){
//     return"
//     kelas :$kelas <br>
//     jurusan : $jurusan 
//     ";
// });


// use App\Http\Controllers\HomeController;

// Route::get('/home', [HomeController::class, 'home']);

// use App\Http\Controllers\TentangController;
// Route::get('/tentang', [TentangController::class, 'tentang']);

// Route::get('/', function(){
//     return "
//     <h1> Selamat Datang di Aplikasi Laravel Saya<h1>
//     <a href='/profil'>profil</a> |
//     <a href='/home'>Home</a> |
//     <a href='/tentang'>Tentang</a>
//     ";
    
// });

// Route::get('/', [App\Http\Controllers\nama_Controller::class, 'nama_method']);

// Route::get('/perpustakaan', [App\Http\Controllers\pageController::class, 'index']);

// Route::get('/', [App\Http\Controlllers\SiswaControllers::class, 'siswa']);
 
// Route::get('/home', [App\Http\Controllers\SiswaController::class, 'index']);

// Route::get('/siswa', [App\Http\Controllers\SiswaController::class, 'tampil']);

// Route::get('/', [App\Http\Controlllers\PerpustakaanControllers::class, 'pepustakaan']);

// Route::get('/perpustakaan', [App\Http\Controllers\PerpustakaanController::class, 'tampil']);


Route::get('nama/{judul}', function($judul){
    return "<center><h1> artikel: $judul</h1></center>";
});

Route::get('/penulis/{nama}/{tahun}',function($nama,$tahun){
    return "<center>
            <h1>Detail Penulis </h1>
            <p>Penulis:$nama</p>
            <p>Tahun Terbit:$tahun</p>
            </center>";
});
Route::get('/buku/{judul}/{nama}/{tahun}', [App\Http\Controllers\BukuController::class, 'buku']);

