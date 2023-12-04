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
        Schema::create('pengurus_provinsi_cabor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_id')->constrained('profil');
            $table->string('masa_bakti')->nullable();
            $table->foreignId('cabor_id')->constrained('cabor');
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengurus_provinsi_cabor');
    }
};
