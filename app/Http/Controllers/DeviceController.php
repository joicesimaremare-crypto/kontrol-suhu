<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\HistoryLog;

class DeviceController extends Controller
{
    /**
     * Menampilkan halaman Manual Control
     */
    public function manual()
    {
        $devices = Device::orderBy('relay_number', 'asc')->get();

        return view('manual', compact('devices'));
    }

    /**
     * Mengubah status satu perangkat (ON / OFF)
     */
    public function setStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|boolean',
        ]);

        $device = Device::findOrFail($id);

        $device->status = $request->status;
        $device->save();

        // Simpan ke History
        HistoryLog::create([
            'activity_type' => 'Manual',
            'device'        => $device->device_name,
            'activity'      => $request->status ? 'ON' : 'OFF',
            'user'          => 'Admin',
            'description'   => $device->device_name . ' diubah menjadi ' . ($request->status ? 'ON' : 'OFF'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui.',
            'device'  => $device
        ]);
    }

    /**
     * Menyalakan semua relay
     */
    public function allOn()
    {
        Device::query()->update([
            'status' => true
        ]);

        // Simpan History
        HistoryLog::create([
            'activity_type' => 'Manual',
            'device'        => 'All Relay',
            'activity'      => 'ALL ON',
            'user'          => 'Admin',
            'description'   => 'Semua relay berhasil dinyalakan',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Semua relay berhasil dinyalakan.'
        ]);
    }

    /**
     * Mematikan semua relay
     */
    public function allOff()
    {
        Device::query()->update([
            'status' => false
        ]);

        // Simpan History
        HistoryLog::create([
            'activity_type' => 'Manual',
            'device'        => 'All Relay',
            'activity'      => 'ALL OFF',
            'user'          => 'Admin',
            'description'   => 'Semua relay berhasil dimatikan',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Semua relay berhasil dimatikan.'
        ]);
    }

    /**
     * Mengambil status semua relay
     * Digunakan oleh ESP32 untuk membaca kondisi relay.
     */
    public function getStatus()
    {
        $devices = Device::orderBy('relay_number', 'asc')->get();

        return response()->json($devices);
    }
}