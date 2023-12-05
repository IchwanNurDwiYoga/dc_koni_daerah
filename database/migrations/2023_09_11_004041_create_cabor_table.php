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
            $table->text('alamat')->nullable();
            $table->string('kontak')->nullable();
            $table->string('nomor_sk')->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->string('foto')->nullable();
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
