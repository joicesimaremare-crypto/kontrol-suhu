<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdaptiveSetting extends Model
{
    protected $fillable = [
        'enable',
        'mode',
        'set_point',
        'temp_min',
        'temp_max',
        'hysteresis',
        'tolerance',
        'sampling_time',
        'heater_delay',
        'is_sent',
        'last_sent_at'
    ];
}