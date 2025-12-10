@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

        @php
            // Memastikan nilai ada, jika tidak ada atau null, gunakan 0
            $tujuanCount = $summary['tujuan'] ?? 0;
            // Memastikan tampilan seperti di wireframe (biru/teal cerah)
        @endphp
        <div
            class="text-white rounded-lg shadow-xl p-6 flex items-center justify-between transition duration-300 transform hover:scale-[1.02]"
            style="background-color: #00bcd4">
            <div class="flex items-center space-x-4">
                <i class="fas fa-location-arrow text-7xl opacity-70"></i>
                <div class="text-right">
                    <p class="text-xl font-light">Tujuan</p>
                    <p class="text-8xl font-bold leading-none">{{ $tujuanCount }}</p>
                </div>
            </div>
        </div>

        @php
            $usersCount = $summary['users'] ?? 0;
        @endphp
        <div
            class="text-white rounded-lg shadow-xl p-6 flex items-center justify-between transition duration-300 transform hover:scale-[1.02]"
            style="background-color: #00bcd4">
            <div class="flex items-center space-x-4">
                <i class="fas fa-list-alt text-7xl opacity-70"></i>
                <div class="text-right">
                    <p class="text-xl font-light">Users</p>
                    <p class="text-8xl font-bold leading-none">{{ $usersCount }}</p>
                </div>
            </div>
        </div>

        @php
            $hasilCount = $summary['hasil'] ?? 0;
        @endphp
        <div
            class="text-white rounded-lg shadow-xl p-6 flex items-center justify-between transition duration-300 transform hover:scale-[1.02]"
            style="background-color: #00bcd4">
            <div class="flex items-center space-x-4">
                <i class="fas fa-list-alt text-7xl opacity-70"></i>
                <div class="text-right">
                    <p class="text-xl font-light">Hasil</p>
                    <p class="text-8xl font-bold leading-none">{{ $hasilCount }}</p>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-8 bg-white p-6 rounded-lg shadow-lg min-h-60">
        <h3 class="text-lg font-semibold text-gray-700">Detail Aktivitas Pengguna</h3>
        <p class="text-gray-500 text-sm mt-2">Area ini dapat digunakan untuk menampilkan tabel data pengguna terbaru atau
            metrik lainnya.</p>
    </div>
@endsection



{{-- @extends('layouts.app')

@section('content')
    <h1>Welcome Admin</h1>

    <div class="card">
        <h3>Tujuan</h3>
        <p>{{ $summary['tujuan'] }} total</p>
    </div>

    <div class="card">
        <h3>Users</h3>
        <p>{{ $summary['users'] }} pengguna</p>
    </div>

    <div class="card">
        <h3>Hasil</h3>
        <p>{{ $summary['hasil'] }} hasil keputusan</p>
    </div>
@endsection --}}
