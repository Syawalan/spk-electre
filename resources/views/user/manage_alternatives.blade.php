@extends('layouts.app')

@section('content')
    <div class="page-container p-6 bg-gray-50 min-h-screen">
        <h2 class="page-title text-2xl font-bold text-gray-800 mb-6 flex items-center border-b pb-3">
            <i class="fas fa-list-ul mr-3 text-indigo-600"></i> Kelola Alternatif untuk: {{ $questionnaire->purpose }}
        </h2>
        <p class="text-gray-500 mb-6">Langkah 2/3: Tentukan semua opsi atau alternatif yang akan dievaluasi dalam keputusan ini.</p>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('status') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid lg:grid-cols-3 gap-8">

            {{-- Form Tambah Alternatif (Kolom 1) --}}
            <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg h-fit">
                <h3 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">Tambah Alternatif Baru</h3>
                <form method="POST" action="{{ route('decision.alternatives.store', $questionnaire->id) }}">
                    @csrf

                    <div class="form-group mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Alternatif</label>
                        <input type="text" id="name" name="name" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
                               placeholder="Contoh: Lokasi A, Mobil Bekas, Pemasok X"
                               required
                               value="{{ old('name') }}">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full btn bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md shadow-md transition duration-150">
                        <i class="fas fa-plus-circle mr-2"></i> Simpan Alternatif
                    </button>

                    {{-- Tombol Lanjut ke Pengisian Matriks --}}
                    {{-- Kondisi: Ada alternatif DAN Kriteria juga sudah terisi --}}
                    @if (!($alternatives ?? collect())->isEmpty() && $questionnaire->criteria->isNotEmpty())
                        <a href="{{ route('decision.fill', $questionnaire->id) }}" 
                           class="w-full mt-3 btn bg-teal-500 hover:bg-teal-600 text-black font-medium py-2 px-4 rounded-md shadow-md transition duration-150 flex justify-center items-center">
                            Lanjut Pengisian Matriks &rarr;
                        </a>
                    @else
                        <p class="text-sm text-gray-500 mt-3 p-3 bg-gray-100 rounded-md">
                            <i class="fas fa-exclamation-triangle mr-2 text-yellow-600"></i> Pastikan Anda memiliki setidaknya 1 Kriteria **dan** 1 Alternatif untuk melanjutkan ke pengisian matriks.
                        </p>
                    @endif
                </form>
            </div>

            {{-- Daftar Alternatif (Kolom 2 & 3) --}}
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">Daftar Alternatif (Total: {{ ($alternatives ?? collect())->count() }})</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Alternatif</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($alternatives as $a)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $a->name }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 italic">
                                        <i class="fas fa-info-circle mr-2"></i> Belum ada alternatif yang ditambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection