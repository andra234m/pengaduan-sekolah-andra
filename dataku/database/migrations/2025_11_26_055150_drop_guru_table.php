<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('guru');
    }

    public function down(): void
    {
        Schema::create('guru', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
