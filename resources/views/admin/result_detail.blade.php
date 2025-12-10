@extends('layouts.app')

@section('content')

    <div class="page-container p-6">

        {{-- Header & Tombol Kembali --}}
        <div class="flex justify-between items-center mb-6 border-b pb-3">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-file-invoice mr-2 text-indigo-600"></i> Detail Hasil Keputusan
            </h2>
            <a href="{{ route('admin.results') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Hasil
            </a>
        </div>

        {{-- RINGKASAN KUESIONER --}}
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <h3 class="text-xl font-semibold border-b pb-2 mb-4 text-indigo-700">Ringkasan Keputusan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                <div>
                    <p class="font-semibold">Tujuan Keputusan:</p>
                    <p class="text-lg font-bold text-gray-900">{{ $questionnaire->purpose ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="font-semibold">Dibuat Oleh:</p>
                    <p>{{ $questionnaire->user->name ?? 'User Dihapus' }}</p>
                </div>
                <div>
                    <p class="font-semibold">Tanggal Dibuat:</p>
                    <p>{{ $questionnaire->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="font-semibold">Kriteria / Alternatif:</p>
                    <p>**{{ $questionnaire->criteria->count() }}** Kriteria /
                        **{{ $questionnaire->alternatives->count() }}** Alternatif</p>
                </div>
            </div>
        </div>

        {{-- RANKING FINAL ELECTRE --}}
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <h3 class="text-xl font-semibold border-b pb-2 mb-4 text-green-700">Ranking Final ELECTRE</h3>
            @if (isset($questionnaire->result->final_ranking) && is_array($questionnaire->result->final_ranking))
                <div class="p-4 bg-green-50 border-l-4 border-green-600">
                    <p class="text-sm font-semibold text-green-800 mb-2">Urutan Alternatif Terbaik:</p>
                    <p class="text-2xl font-extrabold text-green-700">
                        {{ implode(' > ', $questionnaire->result->final_ranking) }}
                    </p>
                </div>
            @else
                <div class="p-4 bg-yellow-50 border-l-4 border-yellow-600 text-yellow-800">
                    Hasil Ranking Belum Tersedia atau Perhitungan Gagal.
                </div>
            @endif
        </div>

        {{-- DETAIL DATA INPUT (KRITERIA & BOBOT) --}}
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <h3 class="text-xl font-semibold border-b pb-2 mb-4 text-gray-700">Kriteria dan Bobot</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kriteria</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Bobot (W)</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($questionnaire->criteria as $criterion)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $criterion->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $criterion->type === 'benefit' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($criterion->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">
                                    {{ $criterion->weight }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MATRIKS KEPUTUSAN X (Alternatif vs Kriteria) --}}
        {{-- ASUMSI: Jawaban (answers) disimpan dalam format yang dapat direkonstruksi menjadi Matriks X --}}
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <h3 class="text-xl font-semibold border-b pb-2 mb-4 text-gray-700">Matriks Keputusan (X)</h3>
            <p class="text-sm text-gray-500 mb-3">Nilai setiap alternatif terhadap kriteria yang diberikan.</p>

            {{-- Bagian ini memerlukan logika di controller untuk merekonstruksi Matriks X dari $questionnaire->answers --}}
            @include('admin.partials.matrix_x_table', ['questionnaire' => $questionnaire])

        </div>

        {{-- MATRIKS-MATRIKS ELECTRE LAINNYA --}}
        {{-- Matriks ini biasanya disimpan dalam JSON atau array di kolom 'result' --}}
        @if ($questionnaire->result)
            <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                <h3 class="text-xl font-semibold border-b pb-2 mb-4 text-gray-700">Hasil Perhitungan Detail ELECTRE</h3>

                {{-- Contoh: Matriks Konkordansi --}}
                @if (isset($questionnaire->result->concordance_matrix))
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-gray-700 mb-3">Matriks Konkordansi (C)</h4>
                        {{-- Logika untuk menampilkan tabel matriks --}}
                        @include('admin.partials.generic_matrix_table', [
                            'matrix' => $questionnaire->result->concordance_matrix,
                            'alternatives' => $questionnaire->alternatives,
                            'format' => 'float',
                        ])
                    </div>
                @endif

                {{-- Contoh: Matriks Diskordansi --}}
                @if (isset($questionnaire->result->discordance_matrix))
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-gray-700 mb-3">Matriks Diskordansi (D)</h4>
                        @include('admin.partials.generic_matrix_table', [
                            'matrix' => $questionnaire->result->discordance_matrix,
                            'alternatives' => $questionnaire->alternatives,
                            'format' => 'float',
                        ])
                    </div>
                @endif

                {{-- Contoh: Matriks Agregasi/Outranking --}}
                @if (isset($questionnaire->result->agregate_matrix))
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-gray-700 mb-3">Matriks Agregasi (E)</h4>
                        @include('admin.partials.generic_matrix_table', [
                            'matrix' => $questionnaire->result->outranking_matrix,
                            'alternatives' => $questionnaire->alternatives,
                            'format' => 'int',
                        ])
                    </div>
                @endif

            </div>
        @endif

    </div>
@endsection
