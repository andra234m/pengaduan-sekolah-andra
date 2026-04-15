<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users (agar guru bisa login)
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->string('nik')->unique();        // Wajib & unik
            $table->string('nuptk')->nullable();
            $table->string('nama');
            $table->string('jk');                   // L / P
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('nama_ibu')->nullable();

            $table->string('sts_pegawai');          // PNS / Honorer
            $table->string('jenis_gtk');            // Guru Mapel / Wali Kelas
            $table->string('jabatan')->nullable();

            $table->string('jenjang')->nullable();  // SD / SMP / SMA

            $table->timestamps();

            // Index mempercepat pencarian
            $table->index(['nik', 'nuptk', 'nama']);
            $table->index(['jenjang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};
