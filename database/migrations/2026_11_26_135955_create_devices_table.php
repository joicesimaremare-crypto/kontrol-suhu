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
        Schema::create('devices', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Nama Perangkat
            $table->string('device_name');

            // Nomor Relay pada Relay Module
            $table->unsignedTinyInteger('relay_number');

            // GPIO ESP32
            $table->unsignedTinyInteger('gpio_pin');

            // Status Relay
            // false = OFF
            // true = ON
            $table->boolean('status')->default(false);

            // Keterangan Perangkat
            $table->enum('device_type', [
                'heater',
                'fan'
            ]);

            // Mode Kontrol
            $table->enum('mode', [
                'manual',
                'automatic'
            ])->default('manual');

            // Catatan
            $table->text('description')->nullable();

            // Created At & Updated At
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};