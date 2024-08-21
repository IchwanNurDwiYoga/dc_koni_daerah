<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $table = 'sarana_prasarana';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table){
            $table->id();
            $table->string('nama');
            $table->foreignId('cabor_id')->constrained('cabor')->onDelete('cascade');
            $table->year('tahun_pengadaan');
            $table->integer('jumlah')->comment('Jumlah barang');
            $table->integer('kondisi_baik');
            $table->integer('kondisi_rusak');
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
