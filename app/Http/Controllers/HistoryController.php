<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoryLog;

class HistoryController extends Controller
{
    /**
     * Menampilkan halaman History
     */
    public function index(Request $request)
    {
        $query = HistoryLog::query();

        // Filter tanggal awal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        // Filter tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter kategori
        if ($request->filled('category') && $request->category != 'Semua') {
            $query->where('activity_type', $request->category);
        }

        $histories = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('history.index', compact('histories'));
    }
}