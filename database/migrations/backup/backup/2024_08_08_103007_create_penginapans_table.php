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
        Schema::create('penginapan', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('cabor_id');
            $table->bigInteger('event_id');
            $table->string('nama_penginapan');
            $table->string('provinsi');
            $table->string('kabupaten');
            $table->text('alamat_lengkap');
            $table->text('lokasi_map');
            $table->text('keterngan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penginapans');
    }
};
