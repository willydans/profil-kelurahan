<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_umkm');              // Nama Warung/Tokonya
            $table->text('deskripsi')->nullable();    // Penjelasan jualan apa (bisa kosong)
            $table->string('pemilik')->nullable();    // Nama pemiliknya (bisa kosong)
            $table->string('alamat')->nullable();     // Alamat lengkap
            $table->string('latitude');               // Koordinat Latitude (Wajib buat Peta)
            $table->string('longitude');              // Koordinat Longitude (Wajib buat Peta)
            $table->string('foto')->nullable();       // Path foto (bisa kosong)
            $table->string('kontak')->nullable();     // Nomor HP/WA (bisa kosong)
            $table->string('kategori')->nullable();   // Misal: Kuliner, Jasa, Toko Kelontong
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};