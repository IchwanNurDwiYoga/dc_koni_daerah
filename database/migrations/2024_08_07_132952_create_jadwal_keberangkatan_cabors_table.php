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
        Schema::create('jadwal_keberangkatan_cabor', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('cabor_id');
            $table->bigInteger('event_id');
            $table->date('tanggal_berangkat');
            $table->date('tanggal_pulang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_keberangkatan_cabors');
    }
};
