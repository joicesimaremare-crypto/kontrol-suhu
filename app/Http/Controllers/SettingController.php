<?php

namespace App\Http\Controllers;

use App\Models\ControlSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = ControlSetting::first();

        if (!$setting) {
            $setting = ControlSetting::create([
                'mode' => 'manual',
                'target_temperature' => 60,
                'target_humidity' => 20,
            ]);
        }

        return view('setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'mode' => 'required',
            'target_temperature' => 'required|numeric',
            'target_humidity' => 'required|numeric',
        ]);

        $setting = ControlSetting::first();

        if (!$setting) {
            $setting = new ControlSetting();
        }

        $setting->mode = $request->mode;
        $setting->target_temperature = $request->target_temperature;
        $setting->target_humidity = $request->target_humidity;
        $setting->save();

        return redirect()->back()->with('success', 'Setting berhasil diperbarui.');
    }
}