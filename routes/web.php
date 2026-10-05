<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::get('/', function () {
    return view('welcome');
});

// Kode untuk Pertemuan 2
Route::get('/latihan-php', function () {
    // Tugas 1: Nama panjang lengkap
    $nama = 'Misye Khalina Aprilia Marbun'; 
    
    // Tugas 1: Array 5 nilai integer (Skenario 2 - Perlu Perbaikan)
    $nilai = [60, 65, 70, 55, 50];  

    // Tugas 2: Fungsi hitung rata-rata
    $hitungRataRata = function (array $data): float {
        $total = 0;
        foreach ($data as $angka) {
            $total += $angka;
        }
        return $total / count($data);
    };

    $rataRata = $hitungRataRata($nilai);

    // Tugas 2: Percabangan Status Lulus
    if ($rataRata >= 75) {
        $status = 'Lulus';
    } else {
        $status = 'Perlu Perbaikan';
    }

    // Mengirim data ke view
    return view('latihan-php', compact('nama', 'nilai', 'rataRata', 'status'));
});