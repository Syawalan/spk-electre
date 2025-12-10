<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard(Request $request)
    {
        // Mengambil semua kuesioner pengguna beserta hasil (result)
        $questionnaires = $request->user()->questionnaires()->with('result')->get();
        
        // 1. Menghitung Keputusan Selesai (Selesai = punya result)
        $completedCount = $questionnaires->filter(function ($q) {
            // Asumsi: Keputusan dianggap selesai jika memiliki record ElectreResult/Result (relasi 'result' tidak null)
            return $q->result !== null;
        })->count();

        // 2. Menghitung Tujuan Aktif / Dalam Proses (Aktif = belum selesai)
        $activeCount = $questionnaires->count() - $completedCount;

        return view('user.dashboard', compact('activeCount', 'completedCount'));
    }
}
