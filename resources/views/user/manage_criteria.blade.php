@extends('layouts.app')

@section('content')
    <div class="page-container p-6">
        <h2 class="page-title text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-cogs mr-3 text-teal-600"></i> Kelola Kriteria: {{ $questionnaire->purpose }}
        </h2>
        <p class="text-gray-500 mb-6">Langkah 1/3: Tentukan kriteria, bobot, dan tipenya (Benefit/Cost).</p>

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

            {{-- Form Tambah Kriteria (Kolom 1) --}}
            <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg h-fit">
                <h3 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">Tambah Kriteria Baru</h3>
                <form method="POST" action="{{ route('decision.criteria.store', $questionnaire->id) }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Kriteria</label>
                        <input type="text" id="name" name="name"
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500"
                            required value="{{ old('name') }}">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="weight" class="block text-sm font-medium text-gray-700">Bobot (0.01 - 1.0)</label>
                        <input type="number" id="weight" name="weight" step="0.01" min="0.01" max="1"
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500"
                            required value="{{ old('weight') }}">
                        @error('weight')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="type" class="block text-sm font-medium text-gray-700">Tipe Kriteria</label>
                        <select id="type" name="type"
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500 bg-white"
                            required>
                            <option value="benefit" {{ old('type') == 'benefit' ? 'selected' : '' }}>Benefit (Semakin Besar,
                                Semakin Baik)</option>
                            <option value="cost" {{ old('type') == 'cost' ? 'selected' : '' }}>Cost (Semakin Kecil,
                                Semakin Baik)</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" style="background-color: #00bcd4"
                        class="w-full btn bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-4 rounded-md shadow-md transition duration-150">
                        <i class="fas fa-save mr-2"></i> Simpan Kriteria
                    </button>

                    {{-- Tombol Lanjut (Menggunakan perbaikan null coalesce) --}}
                    @if (!($criteria ?? collect())->isEmpty())
                        <a href="{{ route('decision.alternatives.manage', $questionnaire->id) }}"
                            class="w-full mt-3 btn bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded-md shadow-md transition duration-150 flex justify-center items-center">
                            Lanjut Kelola Alternatif &rarr;
                        </a>
                    @endif
                </form>
            </div>

            {{-- Daftar Kriteria (Kolom 2 & 3) --}}
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">Daftar Kriteria (Total:
                    {{ ($criteria ?? collect())->count() }})</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Kriteria</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Bobot</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tipe</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($criteria as $c)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $c->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ number_format($c->weight, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($c->type == 'benefit')
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Benefit</span>
                                        @else
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Cost</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3"
                                        class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 italic">
                                        <i class="fas fa-info-circle mr-2"></i> Tambahkan kriteria pertama Anda untuk
                                        melanjutkan.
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
