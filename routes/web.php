<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini tempat mendaftarkan semua URL untuk website.
|
*/

// 1. Route Halaman Utama (Beranda)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Route Halaman Profil (Visi Misi, Sejarah, Struktur Organisasi)
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');

// 3. Route Halaman Statistik (Data Kependudukan & Wilayah)
Route::get('/statistik', [HomeController::class, 'statistik'])->name('statistik');

// 4. Route Halaman Peta Interaktif (Split View Peta & List UMKM)
Route::get('/peta-interaktif', [HomeController::class, 'peta'])->name('peta');

// 5. Route Halaman Chatbot Full Screen
// INI YANG BARU: Biar link "Chatbot" di navbar jalan
Route::get('/chatbot', [HomeController::class, 'chatbotPage'])->name('chatbot.page');

// 6. Route API Chatbot (Untuk kirim pesan & dapat balasan via AJAX)
Route::post('/chat', [HomeController::class, 'chat'])->name('chat.send');