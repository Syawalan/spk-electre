<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DecisionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Root diarahkan ke login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// 🔐 Autentikasi
Route::get('/login', function () {
    return view('auth.login');
});
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🧑‍💼 Admin
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'listUsers'])->name('admin.users');
    Route::get('/admin/questionnaires', [AdminController::class, 'listQuestionnaires'])->name('admin.questionnaires');
    Route::get('/admin/results', [AdminController::class, 'listResults'])->name('admin.results');
    Route::get('/admin/result/detail/{questionnaire}', [AdminController::class, 'resultDetailView'])->name('admin.result.detail');
});

Route::middleware(['auth', 'isUser'])->group(function () {
    
    // --- 1. Mulai Keputusan & Tujuan (Start) ---
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/decision/start', [DecisionController::class, 'startView'])->name('decision.start');
    Route::post('/decision/create', [DecisionController::class, 'start'])->name('decision.create_purpose'); 
    
    // --- 2. Pengelolaan Kriteria & Alternatif ---
    // {questionnaire} adalah ID dari Questionnaire
    
    // Kriteria Management
    Route::get('/decision/{questionnaire}/criteria', [DecisionController::class, 'manageCriteriaView'])->name('decision.criteria.manage');
    Route::post('/decision/{questionnaire}/criteria/store', [DecisionController::class, 'storeCriterion'])->name('decision.criteria.store');

    // Alternatif Management
    Route::get('/decision/{questionnaire}/alternatives', [DecisionController::class, 'manageAlternativesView'])->name('decision.alternatives.manage');
    Route::post('/decision/{questionnaire}/alternatives/store', [DecisionController::class, 'storeAlternative'])->name('decision.alternatives.store');
    
    // --- 3. Pengisian Kuesioner (Fill) ---
    Route::get('/decision/fill/{questionnaire}', [DecisionController::class, 'fillView'])->name('decision.fill');
    Route::post('/decision/answers', [DecisionController::class, 'storeAnswers'])->name('decision.answers');
    
    // --- 4. Proses & Hasil ---
    Route::get('/decision/process/{questionnaire}', [DecisionController::class, 'process'])->name('decision.process');
    Route::get('/user/history', [DecisionController::class, 'historyView'])->name('user.history');
    Route::get('/user/result/{questionnaire}', [DecisionController::class, 'resultView'])->name('user.result'); // Halaman detail hasil
});

