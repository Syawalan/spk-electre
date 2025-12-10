<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Questionnaire;
use App\Models\ElectreResult;

class AdminController extends Controller
{
    public function dashboard()
    {
        $summary = [
            'tujuan' => Questionnaire::count(),
            'users'  => User::where('role', 'user')->count(),
            'hasil'  => ElectreResult::count()
        ];

        return view('admin.dashboard', compact('summary'));
    }

    public function listUsers()
    {
        // Ambil semua pengguna, kecuali mungkin pengguna yang sedang login atau pengguna yang memiliki peran tertentu
        $users = User::where('role', 'user')->get(); // Contoh: ambil hanya user biasa

        // Asumsi: Anda juga perlu mengirimkan objek user yang login untuk master layout
        $user = auth()->user();

        return view('admin.users', compact('users', 'user'));
    }

    public function listQuestionnaires()
    {
        // Ambil semua kuesioner yang sudah diisi oleh user
        $questionnaires = Questionnaire::with('user')->get();
        $user = auth()->user();

        // Redirect ke view 'admin.questionnaires'
        return view('admin.questionnaires', compact('questionnaires', 'user'));
    }

    public function listResults()
    {
        // Ambil semua hasil ELECTRE
        $results = ElectreResult::with('questionnaire.user')->get();
        $user = auth()->user();

        // Redirect ke view 'admin.results'
        return view('admin.results', compact('results', 'user'));
    }

    public function resultDetailView($questionnaireId)
    {
        $questionnaire = Questionnaire::with([
            'criteria',
            'alternatives',
            'answers',
            'result', // ElectreResult
            'user'
        ])->findOrFail($questionnaireId);
        return view('admin.result_detail', compact('questionnaire'));
    }
}
