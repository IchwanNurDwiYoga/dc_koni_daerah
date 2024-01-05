<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $table = 'diklat_pelatih';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelatih_id')->constrained('pelatih');
            // $table->bigInteger('linked_id')->unsigned()->nullable();
            // $table->enum('linked_type', ['atlet', 'pelatih', 'wasit'])->nullable();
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
