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
        Schema::create('atlet', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik')->unique();
            $table->string('nomor_kartu_keluarga')->unique();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('status', ['Belum Menikah', 'Menikah']);
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu', 'Lainnya']);
            $table->string('pekerjaan');
            $table->float('tinggi');
            $table->float('berat');
            $table->string('kondisi_kesehatan');
            $table->string('email');
            $table->string('nomor_hp');
            $table->text('alamat');
            $table->string('kabupaten');
            $table->string('provinsi');
            $table->string('pendidikan_terakhir');
            $table->string('golongan_darah');
            $table->string('foto');
            $table->string('foto_ktp');

            $table->foreignId('cabor_id')->constrained('cabor');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atlet');
    }
};
