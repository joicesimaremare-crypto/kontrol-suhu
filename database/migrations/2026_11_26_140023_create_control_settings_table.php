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
        Schema::create('control_settings', function (Blueprint $table) {
            $table->id();

            // Mode kontrol
            $table->enum('mode', ['manual', 'adaptive'])->default('manual');

            // Target suhu dan kelembapan
            $table->float('target_temperature')->default(60);
            $table->float('target_humidity')->default(20);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('control_settings');
    }
};