<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ControlSetting extends Model
{
    protected $table = 'control_settings';

    protected $fillable = [
        'mode',
        'target_temperature',
        'target_humidity',
    ];
}