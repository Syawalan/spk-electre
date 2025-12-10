@extends('layouts.app')

@section('content')
    <div class="page-container p-6 bg-gray-50 min-h-screen">
        <h2 class="page-title text-2xl font-bold text-gray-800 mb-6 flex items-center border-b pb-3">
            <i class="fas fa-table mr-3 text-purple-600"></i> Pengisian Matriks Keputusan
        </h2>
        <p class="text-gray-500 mb-6">Langkah 3/3: Berikan skor (1-5) untuk setiap alternatif berdasarkan kriteria Anda. Angka 5 adalah skor tertinggi.</p>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i> <span class="block sm:inline">{{ session('status') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 shadow-sm" role="alert">
                <i class="fas fa-times-circle mr-2"></i> <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        
        <div class="content-card bg-white rounded-xl shadow-2xl p-6">
            
            <h3 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">
                Matriks Skor Alternatif vs Kriteria (Skala 1 - 5)
            </h3>
            
            <form id="fillDecisionForm" method="POST" action="{{ route('decision.answers') }}">
                @csrf
                <input type="hidden" name="questionnaire_id" value="{{ $questionnaire->id }}">
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-bold text-gray-700 uppercase tracking-wider sticky-col">
                                    Alternatif
                                </th>
                                @foreach ($criteria as $c)
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider border-l border-gray-300">
                                        {{ $c->name }} 
                                        <div class="text-xs font-normal text-gray-500 mt-1">
                                            (Bobot: **{{ number_format($c->weight, 2) }}**)
                                            @if($c->type == 'cost')
                                                <i class="fas fa-arrow-down text-red-500 ml-1" title="Cost (Makin Kecil Makin Baik)"></i>
                                            @else
                                                <i class="fas fa-arrow-up text-green-500 ml-1" title="Benefit (Makin Besar Makin Baik)"></i>
                                            @endif
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($alternatives as $a)
                                <tr class="hover:bg-indigo-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50 sticky-col border-r border-gray-200">
                                        {{ $a->name }}
                                    </td>
                                    @foreach ($criteria as $c)
                                        <td class="px-4 py-2 text-center border-l border-gray-200">
                                            @php
                                                // Mendapatkan nilai skor yang sudah ada
                                                $answer = $questionnaire->answers
                                                                        ->where('alternative_id', $a->id)
                                                                        ->where('criterion_id', $c->id)
                                                                        ->first();
                                                $scoreValue = $answer ? $answer->score : '';
                                            @endphp
                                            
                                            <input type="number" 
                                                    name="answers[{{ $a->id }}][{{ $c->id }}]" 
                                                    min="1" max="5" 
                                                    value="{{ old('answers.' . $a->id . '.' . $c->id, $scoreValue) }}" 
                                                    required 
                                                    class="score-input w-20 text-center border border-gray-300 rounded-md py-1 focus:ring-purple-500 focus:border-purple-500 shadow-sm transition duration-150">
                                            
                                            @error('answers.' . $a->id . '.' . $c->id)
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8 flex justify-end gap-4">
                    <button type="submit" 
                            class="btn bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg shadow-lg transition duration-150">
                        <i class="fas fa-save mr-2"></i> Simpan Jawaban
                    </button>
                    
                    <a href="{{ route('decision.process', $questionnaire->id) }}" 
                       class="btn bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg shadow-lg transition duration-150 flex items-center">
                        <i class="fas fa-calculator mr-2"></i> Proses ELECTRE &rarr;
                    </a>
                </div>
            </form>
        </div>

        <div class="mt-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 rounded-lg shadow-md max-w-xl mx-auto">
            <div class="flex items-center">
                <i class="fas fa-lightbulb text-xl mr-3"></i>
                <h4 class="font-bold">Skala Penilaian:</h4>
            </div>
            <p class="mt-2 text-sm">
                1: Sangat Buruk (Sangat Tidak Sesuai) | 3: Cukup (Sesuai) | 5: Sangat Baik (Sangat Sesuai)
            </p>
        </div>
    </div>
@endsection