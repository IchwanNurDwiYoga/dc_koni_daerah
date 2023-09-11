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
            $table->string('nama_event')->nullable();
            $table->string('lokasi')->nullable();
            $table->integer('emas');
            $table->integer('perak');
            $table->integer('perunggu');
            $table->string('file_sertifikat');

            $table->foreignId('atlet_id')->constrained('atlet');
            $table->foreignId('event_id')->constrained('event');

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
