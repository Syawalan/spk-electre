@extends('layouts.app')

@section('content')
    <div class="page-container p-6">
        <h2 class="page-title text-3xl font-bold text-gray-800 mb-6">Selamat Datang, {{ auth()->user()->name }} 👋</h2>

        <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-indigo-500">
            <h3 class="text-xl font-semibold text-gray-800">Sistem Pendukung Keputusan ELECTRE</h3>
            <p class="text-gray-500 mt-2 mb-6">
                Dashboard ini menampilkan ringkasan aktivitas Anda. Siap untuk membuat keputusan?
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-6">

                {{-- CARD 1: Tujuan Aktif --}}
                <div
                    class="bg-indigo-600 text-white p-6 rounded-lg shadow-md flex justify-between items-center transition duration-300 hover:bg-indigo-700">
                    <div class="flex flex-col">
                        <p class="text-sm font-light uppercase opacity-90">Tujuan Aktif</p>
                        {{-- DINAMIS: activeCount --}}
                        <p class="text-3xl font-extrabold mt-1">{{ $activeCount ?? 0 }}</p>
                    </div>
                    <i class="fas fa-bullseye text-4xl opacity-50"></i>
                </div>

                {{-- CARD 2: Keputusan Selesai --}}
                <div
                    class="bg-green-600 text-white p-6 rounded-lg shadow-md flex justify-between items-center transition duration-300 hover:bg-green-700">
                    <div class="flex flex-col">
                        <p class="text-sm font-light uppercase opacity-90">Keputusan Selesai</p>
                        {{-- DINAMIS: completedCount --}}
                        <p class="text-3xl font-extrabold mt-1">{{ $completedCount ?? 0 }}</p>
                    </div>
                    <i class="fas fa-check-circle text-4xl opacity-50"></i>
                </div>

                {{-- CARD 3: Mulai Keputusan Baru (Action Button) --}}
                <a href="{{ route('decision.start') }}"
                    class="bg-gray-800 text-white p-6 rounded-lg shadow-md flex items-center justify-center text-center text-lg font-semibold transition duration-300 hover:bg-indigo-700">
                    <i class="fas fa-play mr-2"></i> Mulai Keputusan Baru
                </a>

            </div>
        </div>
    </div>
@endsection
