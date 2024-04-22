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
        Schema::table('profil', function (Blueprint $table) {
            $table->string('ukuran_baju_kaos')->after('ukuran_sepatu');
            $table->string('ukuran_topi');
            $table->string('ukuran_celana_training');
            $table->string('ukuran_celana_jaket_training');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profil', function (Blueprint $table) {
            //
        });
    }
};
