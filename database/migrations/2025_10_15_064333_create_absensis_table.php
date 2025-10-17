<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode_qr')->unique();
            $table->timestamp('waktu_hadir')->nullable();
            $table->string('status')->default('Hadir');
            $table->timestamps();
            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
