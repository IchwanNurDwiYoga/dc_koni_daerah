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
        Schema::create('link_laporan_pemeriksaan_fisik', function (Blueprint $table) {
            $table->id('llpf_id');
            $table->bigInteger('agenda_pf_id');
            $table->bigInteger('cabor_id');
            $table->bigInteger('nomor_pertandingan_id');
            $table->jsonb('atlets_id')->comment('Atlet ids');
            $table->string('gender_atlet_cabor');
            $table->string('link_laporan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('link_laporan_pemeriksaan_fisiks');
    }
};
