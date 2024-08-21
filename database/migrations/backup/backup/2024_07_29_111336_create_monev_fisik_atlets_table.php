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
        Schema::create('monev_fisik_atlet', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('cabor_id');
            $table->string('atlet');
            $table->double('tinggi');
            $table->double('berat');
            $table->string('tahun_lahir');
            $table->string('usia');
            $table->text('hrmax');
            $table->text('vo2max_baseline');
            $table->text('top_line_vo2max');
            $table->text('max_load');
            $table->text('max_duration_per_sesion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monev_fisik_atlet');
    }
};
