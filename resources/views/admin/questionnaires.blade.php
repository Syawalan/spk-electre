@extends('layouts.app')

@section('content')
    
    <div class="page-container">
        <h2 class="page-title">Daftar Kuesioner (Tujuan Pengambilan Keputusan)</h2>

        <div class="content-card shadow-md p-6">
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="header-id">ID</th>
                        <th class="header-purpose">Tujuan Keputusan</th>
                        <th class="header-user">Dibuat Oleh</th>
                        <th class="header-date">Tanggal Dibuat</th>
                        <th class="header-action">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($questionnaires as $q)
                        <tr>
                            <td>{{ $q->id }}</td>
                            <td>{{ $q->purpose }}</td>
                            <td>{{ $q->user->name ?? 'User Dihapus' }}</td>
                            <td>{{ $q->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.results', ['questionnaire_id' => $q->id]) }}" class="text-link-view">
                                    <i class="fas fa-eye mr-1"></i> Lihat Hasil
                                </a>
                                </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 2rem;">
                                Belum ada kuesioner (tujuan keputusan) yang dibuat oleh pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
@endsection

{{-- 
    💡 STYLING KHUSUS UNTUK HALAMAN INI 
    (Menggunakan variabel warna yang sudah didefinisikan di layouts/app.blade.php)
--}}
<style>
    /* Mengambil style dasar dari layouts/app.blade.php */
    .page-title {
        font-size: 1.5rem; /* H2 */
        margin-bottom: 1.5rem;
        color: var(--color-text-dark);
        font-weight: 600;
    }
    .content-card {
        background-color: var(--color-white);
        border-radius: 0.5rem; /* rounded-md */
    }

    /* Styling Tabel Kustom */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }
    .data-table thead {
        border-bottom: 2px solid var(--color-border);
    }
    .data-table th, .data-table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--color-border);
        color: var(--color-text-dark);
    }
    .data-table th {
        background-color: var(--color-background); /* Abu-abu terang */
        font-weight: 600;
        color: var(--color-text-muted);
        text-transform: uppercase;
        font-size: 0.75rem; /* Text-xs */
    }
    .data-table tbody tr:hover {
        background-color: #f0f0f0; /* Hover effect */
    }
    .data-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    /* Styling Link Aksi */
    .text-link-view {
        color: var(--color-primary);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }
    .text-link-view:hover {
        color: var(--color-secondary);
        text-decoration: underline;
    }
</style>