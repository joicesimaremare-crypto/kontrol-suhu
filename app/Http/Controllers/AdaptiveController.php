<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdaptiveSetting;
use App\Models\HistoryLog;

class AdaptiveController extends Controller
{
    /**
     * Menampilkan halaman Adaptive Control
     */
    public function index()
    {
        $setting = AdaptiveSetting::first();

        if (!$setting) {

            $setting = AdaptiveSetting::create([
                'enable' => true,
                'mode' => 'adaptive',
                'set_point' => 60,
                'temp_min' => 55,
                'temp_max' => 65,
                'hysteresis' => 2,
                'tolerance' => 1,
                'sampling_time' => 5,
                'heater_delay' => 10,
            ]);

        }

        return view('adaptive.index', compact('setting'));
    }

    /**
     * Menyimpan pengaturan Adaptive Control
     */
    public function save(Request $request)
    {
        $setting = AdaptiveSetting::first();

        if (!$setting) {
            $setting = new AdaptiveSetting();
        }

        // ==========================
        // Simpan data lama
        // ==========================

        $oldEnable        = $setting->enable;
        $oldMode          = $setting->mode;
        $oldSetPoint      = $setting->set_point;
        $oldTempMin       = $setting->temp_min;
        $oldTempMax       = $setting->temp_max;
        $oldHysteresis    = $setting->hysteresis;
        $oldTolerance     = $setting->tolerance;
        $oldSampling      = $setting->sampling_time;
        $oldHeaterDelay   = $setting->heater_delay;

        // ==========================
        // Update Data
        // ==========================

        $setting->enable         = $request->has('enable');
        $setting->mode           = $request->mode;
        $setting->set_point      = $request->set_point;
        $setting->temp_min       = $request->temp_min;
        $setting->temp_max       = $request->temp_max;
        $setting->hysteresis     = $request->hysteresis;
        $setting->tolerance      = $request->tolerance;
        $setting->sampling_time  = $request->sampling_time;
        $setting->heater_delay   = $request->heater_delay;

        $setting->save();

        // ==========================
        // Simpan History
        // ==========================

        if ($oldEnable != $setting->enable) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Enable',
                'activity'      => ($oldEnable ? 'ON' : 'OFF') . ' → ' . ($setting->enable ? 'ON' : 'OFF'),
                'user'          => 'Admin',
                'description'   => 'Status Adaptive diubah'
            ]);

        }

        if ($oldMode != $setting->mode) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Mode',
                'activity'      => $oldMode . ' → ' . $setting->mode,
                'user'          => 'Admin',
                'description'   => 'Mode Adaptive diubah'
            ]);

        }

        if ($oldSetPoint != $setting->set_point) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Set Point',
                'activity'      => $oldSetPoint . '°C → ' . $setting->set_point . '°C',
                'user'          => 'Admin',
                'description'   => 'Set Point diubah'
            ]);

        }

        if ($oldTempMin != $setting->temp_min) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Minimum Temperature',
                'activity'      => $oldTempMin . '°C → ' . $setting->temp_min . '°C',
                'user'          => 'Admin',
                'description'   => 'Minimum Temperature diubah'
            ]);

        }

        if ($oldTempMax != $setting->temp_max) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Maximum Temperature',
                'activity'      => $oldTempMax . '°C → ' . $setting->temp_max . '°C',
                'user'          => 'Admin',
                'description'   => 'Maximum Temperature diubah'
            ]);

        }

        if ($oldHysteresis != $setting->hysteresis) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Hysteresis',
                'activity'      => $oldHysteresis . ' → ' . $setting->hysteresis,
                'user'          => 'Admin',
                'description'   => 'Hysteresis diubah'
            ]);

        }

        if ($oldTolerance != $setting->tolerance) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Tolerance',
                'activity'      => $oldTolerance . ' → ' . $setting->tolerance,
                'user'          => 'Admin',
                'description'   => 'Tolerance diubah'
            ]);

        }

        if ($oldSampling != $setting->sampling_time) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Sampling Time',
                'activity'      => $oldSampling . 's → ' . $setting->sampling_time . 's',
                'user'          => 'Admin',
                'description'   => 'Sampling Time diubah'
            ]);

        }

        if ($oldHeaterDelay != $setting->heater_delay) {

            HistoryLog::create([
                'activity_type' => 'Adaptive',
                'device'        => 'Heater Delay',
                'activity'      => $oldHeaterDelay . 's → ' . $setting->heater_delay . 's',
                'user'          => 'Admin',
                'description'   => 'Heater Delay diubah'
            ]);

        }

        return redirect()
            ->route('adaptive')
            ->with('success', 'Pengaturan Adaptive Control berhasil disimpan.');
    }
}