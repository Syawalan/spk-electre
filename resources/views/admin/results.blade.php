@extends('layouts.app')

@section('content')

    <div class="page-container">
        <h2 class="page-title">Hasil Keputusan ELECTRE</h2>

        @if ($results->isEmpty())
            <div class="content-card shadow-md p-6">
                <p class="text-muted">Belum ada hasil perhitungan ELECTRE yang tersimpan.</p>
            </div>
        @else
            <div class="results-list">
                @foreach ($results as $r)
                    @php
                        // Ambil ranking (sudah berupa array dari controller/service)
                        $rankingText = implode(' > ', $r->final_ranking ?? ['Tidak Tersedia']);

                        // Ambil tanggal
                        $resultDate = $r->created_at->format('d M Y H:i');
                    @endphp

                    <div class="result-card shadow-md">

                        <div class="card-header-main">
                            <h3 class="card-title-purpose">Tujuan: {{ $r->questionnaire->purpose ?? 'N/A' }}</h3>
                            <span class="card-date">Tanggal Proses: {{ $resultDate }}</span>
                        </div>

                        <div class="card-body-ranking">
                            <strong class="ranking-label">Ranking Final:</strong>
                            <p class="ranking-value">{{ $rankingText }}</p>
                        </div>

                        <div class="card-footer-detail">
                            <p>Dibuat oleh:
                                <strong>{{ $r->questionnaire->user->name ?? 'User Dihapus' }}</strong></p>
                            <a href="{{ route('admin.result.detail', $r->questionnaire->id) }}"
                                class="text-link-view">
                                <i class="fas fa-search-plus mr-1"></i> Lihat Detail Matriks
                                </a>
                            </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection

{{-- 
    💡 STYLING KHUSUS UNTUK HALAMAN INI 
    (Menggunakan variabel warna yang sudah didefinisikan di layouts/app.blade.php)
--}}
<style>
    /* Mengambil style dasar dari layouts/app.blade.php */
    .page-title {
        font-size: 1.5rem;
        /* H2 */
        margin-bottom: 1.5rem;
        color: var(--color-text-dark);
        font-weight: 600;
    }

    .text-muted {
        color: var(--color-text-muted);
    }

    .content-card {
        background-color: var(--color-white);
        border-radius: 0.5rem;
        /* rounded-md */
    }

    /* Styling Daftar Hasil (Cards) */
    .results-list {
        display: grid;
        gap: 1.5rem;
        /* Spasi antar kartu */
    }

    .result-card {
        background-color: var(--color-white);
        border: 1px solid var(--color-border);
        border-radius: 0.5rem;
        overflow: hidden;
        transition: box-shadow 0.3s;
    }

    .result-card:hover {
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    .card-header-main {
        background-color: var(--color-background);
        /* Warna abu-abu terang */
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--color-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-title-purpose {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--color-text-dark);
        margin: 0;
    }

    .card-date {
        font-size: 0.8rem;
        color: var(--color-text-muted);
    }

    .card-body-ranking {
        padding: 1.5rem;
    }

    .ranking-label {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--color-text-dark);
        display: block;
        margin-bottom: 0.5rem;
    }

    .ranking-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--color-primary);
        /* Warna teal/biru utama */
        margin: 0;
    }

    .card-footer-detail {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--color-border);
        background-color: var(--color-white);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
    }

    .card-footer-detail strong {
        font-weight: 600;
    }

    /* Styling Link Aksi (Diambil dari kuesioner) */
    .text-link-view {
        color: var(--color-primary);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
        display: flex;
        align-items: center;
    }

    .text-link-view:hover {
        color: var(--color-secondary);
        text-decoration: underline;
    }

    .mr-1 {
        margin-right: 0.25rem;
    }
</style>
