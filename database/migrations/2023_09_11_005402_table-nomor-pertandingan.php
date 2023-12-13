<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $table = 'nomor_pertandingan';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table){
            $table->id();
            $table->foreignId('event_id')->constrained('event');
            $table->foreignId('cabor_id')->constrained('cabor');
            $table->string('nomor')->comment('Nomor pertandingan');
            $table->enum('gender', ['PUTRA', 'PUTRI', 'TERBUKA', 'CAMPURAN'])->default('PUTRA')->comment('putra, putri, terbuka, campuran');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->table);
    }
};
