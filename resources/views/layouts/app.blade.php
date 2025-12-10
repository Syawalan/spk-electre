<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Chosen One - Decision Support System</title>

    @php
        // Asumsi: Variabel $user sudah dikirim dari Controller,
        // atau kita ambil langsung dari helper Auth jika tersedia
        $user = Auth::user() ?? (object) ['role' => 'guest', 'name' => 'Guest'];
        $userRole = strtolower($user->role ?? 'guest');
        $userName = $user->name ?? $userRole;

        // Fungsi helper untuk menentukan link aktif
        // request()->routeIs() akan memeriksa apakah nama route saat ini cocok
        function isActive($routeName)
        {
            return request()->routeIs($routeName) ? 'active-link' : 'text-gray-700 hover:bg-gray-200';
        }
    @endphp

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --color-primary: #00bcd4;
            /* Teal/Cyan Cerah (Digunakan untuk link aktif & background dashboard) */
            --color-secondary: #0097a7;
            /* Darker Teal (Digunakan untuk hover) */
            --color-text-dark: #1f2937;
            /* Gray 800 (Teks utama) */
            --color-text-muted: #6b7280;
            /* Gray 500 (Teks pendukung) */
            --color-background: #f3f4f6;
            /* Gray 100 (Background utama halaman) */
            --color-white: #ffffff;
            --color-shadow: rgba(0, 0, 0, 0.1);
            /* Bayangan umum */
            --color-border: #e5e7eb;
            /* Border umum (Gray 200) */
            --color-red-600: #dc2626;
            /* Warna Logout */
            --color-red-50: #fef2f2;
            /* Hover Logout */
        }

        .bg-primary {
            var(--color-primary)
        }

        .sidebar {
            width: 250px;
        }

        .active-link {
            background-color: #00bcd4;
            /* Biru terang untuk aktif */
            color: white;
            border-radius: 4px;
        }

        .active-link:hover {
            background-color: #0097a7;
            /* sedikit lebih gelap saat hover */
        }
    </style>
</head>

<body class="bg-gray-100 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">

        <aside class="sidebar bg-white shadow-xl p-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center space-x-2 mb-8">
                    <img src="{{ asset('logo-chosen.png') }}" alt="The Chosen One Logo"
                        class="h-10 w-10 object-contain">
                    <span class="text-lg font-bold text-gray-800">THE CHOSEN ONE</span>
                </div>

                <nav class="space-y-4">
                    @if ($userRole === 'admin')
                        <p class="text-xs font-semibold uppercase text-gray-500">Admin Dashboard</p>

                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('admin.dashboard') }}">
                            <i class="fas fa-home mr-3"></i> Default
                        </a>

                        <p class="text-xs font-semibold uppercase text-gray-500 mt-4 pt-2 border-t">Data Management</p>

                        <a href="{{ route('admin.users') }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('admin.users') }}">
                            <i class="fas fa-users mr-3"></i> Users
                        </a>

                        <a href="{{ route('admin.questionnaires') }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('admin.questionnaires') }}">
                            <i class="fas fa-clipboard-list mr-3"></i> Questionnaires
                        </a>

                        <p class="text-xs font-semibold uppercase text-gray-500 mt-4 pt-2 border-t">Monitoring</p>

                        <a href="{{ route('admin.results') }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('admin.results') }}">
                            <i class="fas fa-poll mr-3"></i> Results
                        </a>
                    @elseif ($userRole === 'user')
                        {{-- KATEGORI 1: USER DASHBOARD --}}
                        <p class="text-xs font-semibold uppercase text-gray-500 mt-4 pt-2 border-t">USER DASHBOARD</p>

                        {{-- Dashboard --}}
                        <a href="{{ route('user.dashboard') }}" {{-- KONSISTENSI STYLE LINK --}}
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('user.dashboard', 'bg-teal-500 text-white', 'text-gray-700 hover:bg-gray-100') }}">
                            <i class="fas fa-home mr-3"></i> Default
                        </a>

                        {{-- KATEGORI 2: DECISION SYSTEM (LANGKAH KERJA) --}}
                        <p class="text-xs font-semibold uppercase text-gray-500 mt-4 pt-2 border-t">DECISION SYSTEM</p>

                        {{-- Start Decision (Langkah Awal) --}}
                        <a href="{{ route('decision.start') }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('decision.start', 'bg-teal-500 text-white', 'text-gray-700 hover:bg-gray-100') }}">
                            <i class="fas fa-play mr-3"></i> Start New Decision
                        </a>

                        {{-- Kelola Kriteria (Placeholder) --}}
                        <a href="{{ route('decision.criteria.manage', ['questionnaire' => 1]) }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('decision.criteria.manage', 'bg-teal-500 text-white', 'text-gray-700 hover:bg-gray-100') }}">
                            <i class="fas fa-cogs mr-3"></i> Kelola Kriteria
                        </a>

                        {{-- Kelola Alternatif (Placeholder) --}}
                        <a href="{{ route('decision.alternatives.manage', ['questionnaire' => 1]) }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('decision.alternatives.manage', 'bg-teal-500 text-white', 'text-gray-700 hover:bg-gray-100') }}">
                            <i class="fas fa-cubes mr-3"></i> Kelola Alternatif
                        </a>

                        {{-- Fill/Matriks (Placeholder) --}}
                        <a href="{{ route('decision.fill', ['questionnaire' => 1]) }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive('decision.fill', 'bg-teal-500 text-white', 'text-gray-700 hover:bg-gray-100') }}">
                            <i class="fas fa-pen-to-square mr-3"></i> Isi Matriks
                        </a>

                        {{-- KATEGORI 3: ANALYSIS & HISTORY --}}
                        <p class="text-xs font-semibold uppercase text-gray-500 mt-4 pt-2 border-t">ANALYSIS & HISTORY
                        </p>

                        {{-- Results / History --}}
                        <a href="{{ route('user.history') }}"
                            class="flex items-center p-3 text-sm font-medium rounded-md {{ isActive(['user.history', 'user.result'], 'bg-teal-500 text-white', 'text-gray-700 hover:bg-gray-100') }}">
                            <i class="fas fa-chart-bar mr-3"></i> Results & History
                        </a>
                    @endif
                </nav>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">

            <header class="bg-white shadow-md h-16 flex items-center justify-between px-6">
                {{-- Kiri: Judul atau Logo Aplikasi --}}
                <h1 class="text-xl font-semibold text-gray-800">
                    {{-- Ganti ini dengan logo atau judul aplikasi Anda --}}
                    DECISION SYSTEM
                </h1>

                {{-- Kanan: Dropdown Profil/Logout --}}
                <div x-data="{ open: false }" class="relative">

                    {{-- Tombol Dropdown (Trigger) --}}
                    <button @click="open = !open"
                        class="flex items-center space-x-2 p-2 rounded-full hover:bg-gray-100 transition duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        aria-expanded="false" aria-haspopup="true">

                        {{-- Ikon Pengguna --}}
                        <i class="fas fa-user-circle text-2xl text-indigo-600"></i>

                        {{-- Nama Pengguna (Opsional, hanya tampil di layar besar) --}}
                        <span class="text-sm font-medium text-gray-700 hidden sm:block">
                            {{ Auth::user()->name ?? 'User' }}
                        </span>

                        {{-- Ikon Panah (untuk menunjukkan dropdown) --}}
                        <i :class="{ 'rotate-180': open, 'rotate-0': !open }"
                            class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200"></i>
                    </button>

                    {{-- Dropdown Menu (Muncul Ketika open = true) --}}
                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" @click.away="open = false"
                        {{-- Tutup ketika klik di luar --}}
                        class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-xl py-1 z-50 origin-top-right">

                        {{-- Item 1: Status Pengguna --}}
                        <div class="px-4 py-2 text-xs text-gray-500 border-b mb-1">
                            Role: **{{ $userRole === 'admin' ? 'Administrator' : 'User' }}**
                        </div>

                        {{-- Item 2: Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-md transition duration-150">
                                <i class="fas fa-sign-out-alt mr-3"></i> Logout
                            </button>
                        </form>

                    </div>
                </div>
            </header>

            <main class="p-6 flex-1">
                @yield('content')
            </main>

        </div>
    </div>
    <script src="//unpkg.com/alpinejs" defer></script>
</body>

</html>




{{-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>THE CHOSEN ONE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="sidebar">
        <h2>THE CHOSEN ONE</h2>
        <ul>
            <li><strong>Dashboard</strong></li>
            <li>Data Management</li>
            <li style="margin-left: 10px;">- Users</li>
            <li>Monitoring</li>
            <li style="margin-left: 10px;">- Questionnaire</li>
            <li style="margin-left: 10px;">- Electre Result</li>
        </ul>
    </div>
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html> --}}
