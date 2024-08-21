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
        Schema::table('achievement', function (Blueprint $table) {
            $table->string('peringkat_atlet')->after('atlet_id')->nullable();
            $table->string('peringkat_lawan')->nullable();
            $table->string('capaian_atlet')->nullable();
            $table->string('capaian_lawan')->nullable();
            $table->string('satuan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('achievement', function (Blueprint $table) {
            //
        });
    }
};
