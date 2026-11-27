<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    /**
     * Nama tabel
     */
    protected $table = 'devices';

    /**
     * Kolom yang boleh diisi
     */
    protected $fillable = [
        'device_name',
        'device_type',
        'relay_number',
        'gpio_pin',
        'status',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'status' => 'boolean',
    ];
}