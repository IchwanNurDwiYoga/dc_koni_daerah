<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $table = 'diklat';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id();
            // $table->foreignId('atlet_id')->constrained('atlet');
            $table->bigInteger('peserta_id')->unsigned()->nullable();
            $table->enum('status_peserta', ['ATLET', 'PELATIH', 'WASIT'])->nullable();
            $table->string('kegiatan');
            $table->date('tanggal')->comment('Tanggal pelaksanaan');
            $table->integer('durasi')->comment('Durasi kegiatan');
            $table->enum('satuan_durasi', ['HARI', 'BULAN'])->default('HARI');
            $table->string('lokasi');
            $table->text('keterangan');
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
