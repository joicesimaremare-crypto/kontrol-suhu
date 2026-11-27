<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\SensorLog;
use App\Models\AdaptiveSetting;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================
        // Device Relay
        // ==========================

        $devices = Device::orderBy('relay_number')->get();

        $heater1 = Device::where('relay_number',2)->first();
        $heater2 = Device::where('relay_number',3)->first();

        $fan1 = Device::where('relay_number',4)->first();
        $fan2 = Device::where('relay_number',5)->first();

        // ==========================
        // Adaptive Setting
        // ==========================

        $setting = AdaptiveSetting::first();

        if(!$setting){

            $setting = (object)[

                'enable'=>true,

                'mode'=>'adaptive',

                'set_point'=>60,

                'temp_min'=>55,

                'temp_max'=>65,

                'hysteresis'=>2,

                'tolerance'=>1,

                'sampling_time'=>5,

                'heater_delay'=>10

            ];

        }

        // ==========================
        // Sensor
        // ==========================

        $sensor = SensorLog::latest()->first();

        if(!$sensor){

            $sensor=(object)[

                'temperature'=>0,

                'humidity'=>0,

                'voltage'=>0,

                'current'=>0,

                'power'=>0,

                'energy'=>0,

                'frequency'=>0,

                'pf'=>0

            ];

        }

        return view('dashboard',compact(

            'devices',

            'heater1',

            'heater2',

            'fan1',

            'fan2',

            'sensor',

            'setting'

        ));
    }
}