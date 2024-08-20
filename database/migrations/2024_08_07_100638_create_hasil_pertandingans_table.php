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
        Schema::create('hasil_pertandingan', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('cabor_id');
            $table->bigInteger('event_id')->nullable()->default(62);
            $table->bigInteger('nomor_id');
            $table->string('babak');
            $table->string('medali')->nullable()->default('tanpa medali');
            $table->string('laga');
            $table->string('peringkat');
            $table->enum('satuan', ['skor', 'poin', 'angkatan/beban', 'waktu']);
            $table->string('hasil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_pertandingans');
    }
};
