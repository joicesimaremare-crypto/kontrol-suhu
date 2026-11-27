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
        Schema::create('history_logs', function (Blueprint $table) {

            $table->id();

            // Jenis aktivitas
            $table->string('activity_type');
            // contoh:
            // Manual
            // Adaptive
            // System
            // MQTT

            // Nama perangkat
            $table->string('device');

            // Aktivitas
            $table->string('activity');

            // User yang melakukan
            $table->string('user')->default('System');

            // Keterangan tambahan
            $table->text('description')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_logs');
    }
};