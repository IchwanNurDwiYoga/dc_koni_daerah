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
        Schema::table('profile', function (Blueprint $table) {
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile', function (Blueprint $table) {
            $table->string('no_bpjs_kesehatan')->after('berat')->nullable();
            $table->string('no_bpjs_ketenagakerjaan')->nullable();
            $table->string('ukuran_baju')->nullable();
            $table->string('ukuran_sepatu')->nullable();
            $table->string('ukuran_training_spek')->nullable();
            $table->string('alamat_domisili')->nullable();
        });
    }
};
