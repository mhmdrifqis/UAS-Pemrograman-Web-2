<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pendaftarans', function (Blueprint $table) {
        $table->id();
        $table->string('no_daftar')->unique();
        $table->string('nama_pemohon');
        $table->date('tgl_daftar');
        $table->date('jadwal_datang');
        $table->time('jam_datang')->default('08:00:00');
        
        // --- DATA DAFTAR ULANG ---
        $table->boolean('berkas_ktp')->default(false);
        $table->boolean('berkas_kk')->default(false);
        $table->boolean('berkas_ijazah')->default(false);
        
        // --- BARIS INI KEMUNGKINAN HILANG/BELUM ADA ---
        $table->string('keperluan')->nullable(); // <--- WAJIB TAMBAH INI
        
        $table->string('keterangan')->nullable();
        $table->string('no_antrian')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
