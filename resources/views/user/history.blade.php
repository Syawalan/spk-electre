@extends('layouts.app')

@section('content')
    <div class="page-container p-6 bg-gray-50 min-h-screen">
        <h2 class="page-title text-2xl font-bold text-gray-800 mb-6 flex items-center border-b pb-3">
            <i class="fas fa-history mr-3 text-red-600"></i> Riwayat Keputusan Anda
        </h2>
        <p class="text-gray-500 mb-6">Daftar semua proses pengambilan keputusan yang telah Anda mulai.</p>

        <div class="space-y-4">
            @forelse ($histories as $q)
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 {{ $q->result ? 'border-green-500' : 'border-blue-500' }} hover:shadow-xl transition duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">{{ $q->purpose }}</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Dibuat pada: {{ $q->created_at->format('d M Y') }}
                            </p>
                        </div>
                        <div class="text-right">
                            @if ($q->result)
                                <span class="text-sm px-3 py-1 bg-green-100 text-green-700 rounded-full font-medium">Selesai (Result Available)</span>
                            @else
                                <span class="text-sm px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full font-medium">Draft / Belum Diproses</span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 flex gap-4 text-sm text-gray-600">
                        <p><i class="fas fa-cogs mr-1"></i> Kriteria: **{{ $q->criteria->count() }}**</p>
                        <p><i class="fas fa-cubes mr-1"></i> Alternatif: **{{ $q->alternatives->count() }}**</p>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end gap-3">
                        @if ($q->result)
                            {{-- Link ke halaman Hasil Detail --}}
                            <a href="{{ route('user.result', $q->id) }}" class="btn bg-red-600 hover:bg-red-700 text-white text-sm py-2 px-3 rounded-md">
                                <i class="fas fa-chart-bar mr-1"></i> Lihat Hasil
                            </a>
                        @else
                            {{-- Link kembali ke halaman pengisian matriks jika belum selesai --}}
                            <a href="{{ route('decision.fill', $q->id) }}" class="btn bg-indigo-600 hover:bg-indigo-700 text-white text-sm py-2 px-3 rounded-md">
                                <i class="fas fa-pen-to-square mr-1"></i> Lanjutkan Pengisian
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center p-10 bg-white rounded-xl shadow-lg">
                    <i class="fas fa-frown text-4xl text-gray-400 mb-3"></i>
                    <p class="text-gray-600">Anda belum memiliki riwayat keputusan. Mulai proses baru sekarang!</p>
                    <a href="{{ route('decision.start') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-800 font-medium">
                        <i class="fas fa-play mr-1"></i> Mulai Keputusan Baru
                    </a>
                </div>
            @endforelse
        </div>
        
        {{-- Tampilkan Link Pagination --}}
        <div class="mt-6">
            {{ $histories->links() }}
        </div>
    </div>
@endsection