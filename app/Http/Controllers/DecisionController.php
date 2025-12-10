<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Models\Criterion;
use App\Models\Alternative;
use App\Models\QuestionnaireAnswer;
use App\Services\ElectreService;
use Illuminate\Support\Facades\Auth;

class DecisionController extends Controller
{
    // =======================================================
    // I. START & VIEW METHODS
    // =======================================================

    public function startView()
    {
        return view('user.start');
    }

    public function start(Request $request)
    {
        // 1. Menyimpan Tujuan
        $request->validate(['purpose' => 'required']);
        $questionnaire = Questionnaire::create([
            'user_id' => $request->user()->id,
            'purpose' => $request->purpose
        ]);

        // 2. Redirect ke halaman pengelolaan Kriteria
        return redirect()->route('decision.criteria.manage', $questionnaire->id)
            ->with('status', 'Tujuan keputusan berhasil dibuat! Lanjutkan dengan mendefinisikan Kriteria.');
    }

    // =======================================================
    // II. KELOLA KRITERIA & ALTERNATIF
    // =======================================================

    public function manageCriteriaView(Questionnaire $questionnaire)
    {
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403);
        }
        $criteria = $questionnaire->criteria;
        return view('user.manage_criteria', compact('questionnaire', 'criteria'));
    }

    public function storeCriterion(Request $request, Questionnaire $questionnaire)
    {
        // 1. Verifikasi Kepemilikan (Guardrail)
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Validasi Data
        $request->validate([
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0.01|max:1',
            'type' => 'required|in:benefit,cost',
        ]);

        // 3. Simpan Data Kriteria Baru
        // Menggunakan relasi $questionnaire->criteria() akan otomatis 
        // mengisi kolom 'questionnaire_id' dengan ID kuesioner yang benar.
        $questionnaire->criteria()->create($request->all());

        // 4. Redirect ke halaman Kriteria (GET request) dengan status sukses
        // Ini akan memanggil manageCriteriaView lagi, yang akan memuat data terbaru.
        return redirect()->route('decision.criteria.manage', $questionnaire->id)
            ->with('status', 'Kriteria "' . $request->name . '" berhasil ditambahkan.');
    }

    public function manageAlternativesView(Questionnaire $questionnaire)
    {
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403);
        }
        $alternatives = $questionnaire->alternatives;
        return view('user.manage_alternatives', compact('questionnaire', 'alternatives'));
    }

    public function storeAlternative(Request $request, Questionnaire $questionnaire)
    {
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate(['name' => 'required|string|max:255']);

        // 💡 PERBAIKAN: Gunakan $request->all() jika fillable sudah lengkap, 
        // atau pastikan Anda menyertakan kolom yang mungkin diisi oleh relasi.
        $questionnaire->alternatives()->create($request->all());
        // Jika Anda hanya ingin menyimpan name, kode Anda sebelumnya juga OK:
        // $questionnaire->alternatives()->create(['name' => $request->name]);

        // Mengalihkan ke halaman yang sama (GET request)
        return redirect()->route('decision.alternatives.manage', $questionnaire->id)
            ->with('status', 'Alternatif berhasil ditambahkan.');
    }

    // =======================================================
    // III. PENGISIAN MATRIKS (FILL)
    // =======================================================

    public function fillView(Questionnaire $questionnaire)
    {
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403);
        }

        // Ambil data yang relevan dengan kuesioner ini
        $alternatives = $questionnaire->alternatives;
        $criteria = $questionnaire->criteria;

        if ($alternatives->isEmpty() || $criteria->isEmpty()) {
            return redirect()->route('decision.criteria.manage', $questionnaire->id)
                ->with('error', 'Harap lengkapi Kriteria dan Alternatif terlebih dahulu.');
        }

        return view('user.fill', compact('questionnaire', 'alternatives', 'criteria'));
    }

    public function storeAnswers(Request $request)
    {
        $request->validate([
            'questionnaire_id' => 'required|exists:questionnaires,id',
            'answers' => 'required|array'
        ]);

        $questionnaire = Questionnaire::findOrFail($request->questionnaire_id);
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403);
        }

        // Hapus jawaban lama dan simpan yang baru
        $questionnaire->answers()->delete();

        foreach ($request->answers as $alternativeId => $criterionScores) {
            foreach ($criterionScores as $criterionId => $score) {
                QuestionnaireAnswer::create([
                    'questionnaire_id' => $questionnaire->id,
                    'criterion_id' => $criterionId,
                    'alternative_id' => $alternativeId,
                    'score' => $score
                ]);
            }
        }
        return back()->with('status', 'Jawaban berhasil disimpan. Anda dapat melanjutkan ke proses perhitungan.');
    }

    // =======================================================
    // IV. PROSES & HASIL
    // =======================================================

    public function process(Questionnaire $questionnaire)
    {
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403);
        }

        // Cek apakah ada jawaban yang cukup
        if ($questionnaire->answers->isEmpty() || $questionnaire->alternatives->count() < 2 || $questionnaire->criteria->count() < 1) {
            return back()->with('error', 'Data tidak lengkap. Harap lengkapi Matriks, Kriteria (min 1) dan Alternatif (min 2).');
        }

        // 1. Lakukan Perhitungan ELECTRE
        $service = new ElectreService();
        $resultData = $service->calculate($questionnaire);

        // 2. Simpan Hasil ke database (ke Model ElectreResult)
        $questionnaire->result()->updateOrCreate(
            ['questionnaire_id' => $questionnaire->id],
            ['result_data' => json_encode($resultData)] // Simpan array hasil sebagai JSON string
        );

        // 3. Redirect ke halaman hasil
        return redirect()->route('user.result', $questionnaire->id)
            ->with('status', 'Perhitungan selesai! Berikut adalah hasil ranking final.');
    }

    public function historyView()
    {
        // Mengambil ID pengguna yang sedang login
        $userId = Auth::id();

        // Mengambil semua kuesioner yang dibuat oleh pengguna tersebut.
        // Kami juga mengambil relasi 'result' (jika ada) dan 'criteria' untuk ditampilkan.
        $histories = Questionnaire::where('user_id', $userId)
            ->with(['criteria', 'alternatives', 'result'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // Gunakan pagination untuk data yang banyak

        // Mengirim data ke view
        return view('user.history', compact('histories'));
    }

    public function resultView(Questionnaire $questionnaire)
    {
        if ($questionnaire->user_id !== Auth::id()) {
            abort(403);
        }

        // Asumsi: Model ElectreResult memiliki relasi 'result' di Questionnaire
        $result = $questionnaire->result;

        if (!$result) {
            return back()->with('error', 'Hasil ELECTRE untuk keputusan ini belum diproses.');
        }

        // Kirim data hasil yang sudah di-cast ke view
        return view('user.result', compact('questionnaire', 'result'));
    }
}




// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Questionnaire;
// use App\Models\QuestionnaireAnswer;
// use App\Models\Criterion;
// use App\Models\Alternative;
// use App\Services\ElectreService;

// class DecisionController extends Controller
// {
//     public function startView()
//     {
//         return view('user.start'); // <-- Disesuaikan ke 'user.start'
//     }

//     public function fillView($id)
//     {
//         // Pastikan questionnaire di-load
//         $questionnaire = Questionnaire::findOrFail($id);
        
//         // Ambil data yang dibutuhkan oleh view
//         // Pastikan model Alternative dan Criterion sudah di-setup
//         $alternatives = Alternative::all(); 
//         $criteria = Criterion::all();      

//         return view('user.fill', compact('questionnaire', 'alternatives', 'criteria')); // <-- Disesuaikan ke 'user.fill'
//     }

//     public function historyView(Request $request)
//     {
//         // Menggunakan logika untuk mendapatkan riwayat user yang sedang login
//         $history = $request->user()->questionnaires()->with('result')->get();
        
//         return view('user.history', compact('history')); // <-- Disesuaikan ke 'user.history'
//     }

//     public function start(Request $request)
//     {
//         $request->validate(['purpose' => 'required']);
//         $questionnaire = Questionnaire::create([
//             'user_id' => $request->user()->id,
//             'purpose' => $request->purpose
//         ]);
//         if ($request->wantsJson()) {
//             // Digunakan oleh AJAX dari frontend
//             return response()->json([
//                 'message' => 'Tujuan berhasil disimpan.', 
//                 'questionnaire' => $questionnaire
//             ]);
//         }
        
//         // Digunakan jika form dikirim secara tradisional (tanpa AJAX)
//         return redirect()->route('decision.fill', $questionnaire->id)
//                          ->with('status', 'Tujuan keputusan berhasil dibuat! Lanjutkan pengisian matriks.');
//     }

//     public function storeAnswers(Request $request)
//     {
//         $request->validate([
//             'questionnaire_id' => 'required|exists:questionnaires,id',
//             'answers' => 'required|array'
//         ]);

//         foreach ($request->answers as $answer) {
//             QuestionnaireAnswer::create([
//                 'questionnaire_id' => $request->questionnaire_id,
//                 'criterion_id' => $answer['criterion_id'],
//                 'alternative_id' => $answer['alternative_id'],
//                 'score' => $answer['score']
//             ]);
//         }

//         if ($request->wantsJson()) {
//             return response()->json(['message' => 'Jawaban berhasil disimpan.']);
//         }

//         // Redirect kembali ke halaman pengisian dengan status sukses
//         return back()->with('status', 'Jawaban Anda berhasil diperbarui.');
//     }

//     public function process($id, Request $request)
//     {
//         $questionnaire = Questionnaire::with('answers.criterion', 'answers.alternative')->findOrFail($id);
//         $service = new ElectreService();
//         $result = $service->calculate($questionnaire);
//         if ($request->wantsJson()) {
//             return response()->json(['message' => 'Perhitungan selesai', 'result' => $result]);
//         }

//         // Redirect ke halaman history/detail hasil dengan status sukses
//         return redirect()->route('user.history') // Asumsi Anda ingin user melihat riwayat
//                          ->with('status', 'Perhitungan ELECTRE selesai! Lihat hasil ranking Anda di bawah.');
//     }

//     public function history(Request $request)
//     {
//         $history = $request->user()->questionnaires()->with('result')->get();
//         return response()->json(['history' => $history]);
//     }
// }
