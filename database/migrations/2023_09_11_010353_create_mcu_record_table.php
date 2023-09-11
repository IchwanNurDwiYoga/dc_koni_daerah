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
        Schema::create('mcu_record', function (Blueprint $table) {
            $table->id();
            $table->text('hasil');
            $table->string('file_mcu');

            $table->foreignId('mcu_id')->constrained('mcu');
            $table->foreignId('atlet_id')->constrained('atlet');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcu_record');
    }
};
