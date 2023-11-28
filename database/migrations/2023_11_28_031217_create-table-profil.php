<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $table = 'profil';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table){
            $table->id();
            $table->string('nama');
            $table->string('gelar_depan')->nullable();
            $table->string('gelar_belakang')->nullable();
            $table->string('nik')->unique()->nullable();
            $table->string('no_kk')->unique()->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('status', ['Belum Menikah', 'Menikah']);
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu', 'Lainnya']);
            $table->string('pekerjaan');
            $table->string('kabupaten');
            $table->string('provinsi');
            $table->string('pendidikan_terakhir');
            $table->string('email');
            $table->string('nomor_hp');
            $table->text('alamat');
            $table->string('foto');
            $table->string('golongan_darah');
            $table->string('foto');
            $table->string('foto_ktp');
            $table->float('tinggi');
            $table->float('berat');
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
