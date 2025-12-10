@extends('layouts.app')

@section('content')
    <div class="page-container p-6 bg-gray-50 min-h-screen">
        <h2 class="page-title text-3xl font-bold text-gray-800 mb-6 flex items-center border-b pb-3">
            <i class="fas fa-trophy mr-3 text-yellow-600"></i> Hasil Keputusan: {{ $questionnaire->purpose }}
        </h2>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 shadow-sm"
                role="alert">
                <i class="fas fa-check-circle mr-2"></i> <span class="block sm:inline">{{ session('status') }}</span>
            </div>
        @endif

        <div class="grid lg:grid-cols-3 gap-8">

            {{-- 1. Peringkat Final (Kolom Kiri) --}}
            <div class="lg:col-span-1 bg-white p-8 rounded-xl shadow-2xl h-fit border-t-4 border-yellow-500">
                <h3 class="text-2xl font-extrabold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-star mr-2 text-yellow-500"></i> Peringkat Final
                </h3>

                <ol class="list-none p-0 space-y-3">
                    @foreach ($result['final_ranking'] as $index => $alternativeName)
                        @php
                            $isTop = $index === 0;
                            $rankColor = $isTop
                                ? 'bg-yellow-100 border-yellow-500 text-yellow-800 font-bold shadow-md'
                                : 'bg-white border-gray-200 text-gray-700';
                            $rankIcon = $isTop ? '👑' : ($index === 1 ? '🥈' : ($index === 2 ? '🥉' : $index + 1));
                        @endphp

                        <li class="flex items-center p-4 border rounded-lg {{ $rankColor }} transition duration-200">
                            <span class="rank-number text-lg mr-4 w-8 text-center">
                                {{ $rankIcon }}
                            </span>
                            <span class="rank-name text-lg flex-grow">{{ $alternativeName }}</span>
                            @if ($isTop)
                                <span class="badge bg-yellow-500 text-white text-xs px-3 py-1 rounded-full">Pilihan
                                    Terbaik</span>
                            @endif
                        </li>
                    @endforeach
                </ol>

                <div class="mt-6 text-center">
                    <a href="{{ route('user.history') }}"
                        class="text-sm text-indigo-600 hover:text-indigo-800 transition duration-150">
                        <i class="fas fa-history mr-1"></i> Lihat Riwayat Keputusan
                    </a>
                </div>
            </div>

            {{-- 2. Detail Matriks (Kolom Kanan) --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Ringkasan Metode --}}
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-indigo-500">
                    <h3 class="text-xl font-semibold text-indigo-700 mb-2 flex items-center">
                        <i class="fas fa-brain mr-2"></i> Ringkasan Metode
                    </h3>
                    <p class="text-gray-600">
                        Keputusan ini diproses menggunakan metode **ELECTRE**, yang mengidentifikasi alternatif terbaik
                        berdasarkan hubungan **Outranking** (dominasi) dengan mempertimbangkan matriks Concordance dan
                        Discordance.
                    </p>
                </div>

                {{-- Matriks Dominansi Agregat (Final Cut) --}}
                @if (isset($result['outranking_matrix']))
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <h3 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">Matriks Outranking Final
                            (Dominansi Agregat)</h3>
                        <p class="text-sm text-gray-500 mb-4">Nilai 1 berarti Alternatif Baris mendominasi Alternatif Kolom
                            setelah melalui proses pemotongan (cut-off).</p>

                        <div class="overflow-x-auto">
                            {{-- Ganti aggregate_dominance dengan outranking_matrix yang harusnya ada di model --}}
                            <table class="min-w-full divide-y divide-gray-200 border">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th
                                            class="px-3 py-2 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider sticky-col border-r">
                                            Alternatif</th>
                                        {{-- Menggunakan alternatif sebagai header kolom --}}
                                        @foreach (array_keys($result['outranking_matrix']) as $alt)
                                            <th
                                                class="px-3 py-2 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider border-l">
                                                {{ $alt }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($result['outranking_matrix'] as $altRowName => $row)
                                        <tr class="hover:bg-gray-50">
                                            <th
                                                class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50 sticky-col border-r">
                                                {{ $altRowName }}</th>
                                            @foreach ($row as $value)
                                                <td
                                                    class="px-3 py-2 text-center text-sm font-medium border-l 
                                                    {{ $value == 1 ? 'bg-teal-100 text-teal-800 font-bold' : 'text-gray-500' }}">
                                                    {{ $value }}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                {{-- Saran: Tambahkan Matriks Concordance dan Discordance sebagai detail tambahan di sini --}}

            </div>
        </div>
    </div>
@endsection
