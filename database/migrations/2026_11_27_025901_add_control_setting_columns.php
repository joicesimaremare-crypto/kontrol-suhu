<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::table('control_settings', function (Blueprint $table) {

            // Tambahkan hanya jika kolom belum ada
            if (!Schema::hasColumn('control_settings', 'mode')) {
                $table->enum('mode', ['manual', 'adaptive'])
                      ->default('manual')
                      ->after('id');
            }

            if (!Schema::hasColumn('control_settings', 'target_temperature')) {
                $table->float('target_temperature')
                      ->default(60)
                      ->after('mode');
            }

            if (!Schema::hasColumn('control_settings', 'target_humidity')) {
                $table->float('target_humidity')
                      ->default(20)
                      ->after('target_temperature');
            }
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::table('control_settings', function (Blueprint $table) {

            if (Schema::hasColumn('control_settings', 'mode')) {
                $table->dropColumn('mode');
            }

            if (Schema::hasColumn('control_settings', 'target_temperature')) {
                $table->dropColumn('target_temperature');
            }

            if (Schema::hasColumn('control_settings', 'target_humidity')) {
                $table->dropColumn('target_humidity');
            }
        });
    }
};