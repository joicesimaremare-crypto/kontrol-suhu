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
        Schema::create('adaptive_settings', function (Blueprint $table) {

            $table->id();

            // Enable / Disable Adaptive Control
            $table->boolean('enable')->default(true);

            // Mode Sistem
            $table->enum('mode', ['adaptive', 'manual'])
                  ->default('adaptive');

            // Target Suhu
            $table->float('set_point')->default(60);

            // Batas Minimum
            $table->float('temp_min')->default(55);

            // Batas Maksimum
            $table->float('temp_max')->default(65);

            // Parameter Adaptive
            $table->float('hysteresis')->default(2);

            $table->float('tolerance')->default(1);

            $table->integer('sampling_time')->default(5);

            $table->integer('heater_delay')->default(10);

            // Status Sinkronisasi ESP32
            $table->boolean('is_sent')
                  ->default(false);

            $table->timestamp('last_sent_at')
                  ->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adaptive_settings');
    }
};