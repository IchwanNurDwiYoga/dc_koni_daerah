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
        Schema::table('atlet', function (Blueprint $table) {
            $table->unsignedBigInteger('pelatih_id')->after('kondisi_kesehatan')->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('atlet', function (Blueprint $table) {
            //
        });
    }
};
