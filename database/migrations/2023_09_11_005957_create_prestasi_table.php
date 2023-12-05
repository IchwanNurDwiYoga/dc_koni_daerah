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
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('event');
            $table->foreignId('cabor_id')->constrained('cabor');
            $table->foreignId('nomor_pertandingan_id')->constrained('nomor_pertandingan');
            $table->foreignId('fase_id')->constrained('fase_pertandingan');
            $table->enum('medali', ['EMAS', 'PERAK', 'PERUNGGU'])->nullable();
            $table->jsonb('atlet_id')->comment('Atlet ids');
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
