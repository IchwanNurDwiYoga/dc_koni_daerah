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
        Schema::create('cabor', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe', ['INDIVIDU', 'BEREGU'])->default('INDIVIDU');
            $table->text('alamat');
            $table->string('kontak');
            $table->string('nomor_sk');
            $table->date('tanggal_sk');
            $table->string('masa_bakti');
            $table->string('foto');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabor');
    }
};
