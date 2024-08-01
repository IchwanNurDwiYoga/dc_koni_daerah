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
        Schema::create('venue_events', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('event_id');
            $table->string('foto');
            $table->string('nama_venue');
            $table->string('provinsi');
            $table->string('kabupaten');
            $table->string('lokasi_map')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venue_events');
    }
};
