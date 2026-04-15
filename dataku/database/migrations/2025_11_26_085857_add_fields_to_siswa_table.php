<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('nama')->after('id');
            $table->string('nis')->after('nama');
            $table->string('nisn')->after('nis');
            $table->string('tempat_lahir')->after('nisn');
            $table->date('tanggal_lahir')->after('tempat_lahir');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn(['nama','nis','nisn','tempat_lahir','tanggal_lahir']);
        });
    }
};
