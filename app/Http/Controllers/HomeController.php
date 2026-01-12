<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Umkm;           // Model untuk Peta
use App\Models\KnowledgeBase;  // Model untuk Chatbot

class HomeController extends Controller
{
    /**
     * Menampilkan Halaman Utama (Beranda + Peta Preview)
     */
    public function index()
    {
        // Ambil semua data UMKM dari database
        $umkms = Umkm::all();
        
        return view('welcome', compact('umkms'));
    }

    /**
     * Menampilkan Halaman Profil (Visi Misi, Sejarah, Struktur)
     */
    public function profil()
    {
        return view('profil');
    }

    /**
     * Menampilkan Halaman Statistik
     */
    public function statistik()
    {
        return view('statistik');
    }

    /**
     * Menampilkan Halaman Peta Interaktif (Full Screen & List)
     */
    public function peta()
    {
        // Kita ambil data UMKM juga di sini buat jaga-jaga kalau mau pakai data DB
        $umkms = Umkm::all();
        return view('peta', compact('umkms'));
    }

    /**
     * Menampilkan Halaman Chatbot Full Screen
     * (INI YANG BARU DITAMBAHKAN)
     */
    public function chatbotPage()
    {
        return view('chatbot');
    }

    /**
     * Logika Chatbot Sederhana (API Backend)
     */
    public function chat(Request $request)
    {
        $pesanUser = strtolower($request->input('message'));
        
        // 1. Cek Logic Database (Tanya Jawab Dinamis)
        try {
            // Cari kata kunci di database yang mirip dengan input user
            $jawaban = KnowledgeBase::where('kata_kunci', 'LIKE', "%{$pesanUser}%")->first();
            
            if ($jawaban) {
                return response()->json(['reply' => $jawaban->jawaban]);
            }
        } catch (\Exception $e) {
            // Abaikan error jika tabel belum ada
        }

        // 2. Logic Hardcoded (Jawaban Default)
        
        // Pertanyaan seputar UMKM
        if (str_contains($pesanUser, 'umkm') || str_contains($pesanUser, 'jumlah')) {
            $count = Umkm::count();
            return response()->json(['reply' => "Saat ini terdapat $count UMKM yang terdaftar di wilayah Kelurahan Kupang Kota."]);
        }

        // Sapaan
        if (str_contains($pesanUser, 'halo') || str_contains($pesanUser, 'hai') || str_contains($pesanUser, 'selamat')) {
            return response()->json(['reply' => "Halo warga! Saya asisten virtual Kelurahan. Ada yang bisa saya bantu seputar layanan atau lokasi?"]);
        }

        // Lokasi Kantor
        if (str_contains($pesanUser, 'alamat') || str_contains($pesanUser, 'lokasi') || str_contains($pesanUser, 'kantor')) {
            return response()->json(['reply' => "Kantor kami berlokasi di Jl. Kupang Kota No. 1, Teluk Betung Utara, Bandar Lampung."]);
        }
        
        // Jam Buka
        if (str_contains($pesanUser, 'jam') || str_contains($pesanUser, 'buka')) {
            return response()->json(['reply' => "Pelayanan kantor buka Senin-Jumat pukul 08.00 - 16.00 WIB."]);
        }
        
        // Statistik
        if (str_contains($pesanUser, 'penduduk') || str_contains($pesanUser, 'warga')) {
            return response()->json(['reply' => "Total penduduk saat ini adalah 8,542 jiwa."]);
        }

        // 3. Fallback
        return response()->json(['reply' => "Maaf, saya belum mengerti pertanyaan itu. Coba tanya seputar 'alamat kantor', 'jumlah umkm', atau 'jam buka'."]);
    }
}