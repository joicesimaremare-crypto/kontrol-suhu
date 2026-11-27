<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryLog extends Model
{
    /**
     * Nama tabel
     */
    protected $table = 'history_logs';

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'activity_type',
        'device',
        'activity',
        'user',
        'description',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}