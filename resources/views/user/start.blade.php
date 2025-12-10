@extends('layouts.app')

@section('content')
    <div class="page-container p-6 bg-gray-50 min-h-screen">
        <h2 class="page-title text-3xl font-bold text-gray-800 border-b pb-3 mb-6 flex items-center">
            <i class="fas fa-bullseye mr-3 text-indigo-600"></i> Mulai Proses Keputusan Baru
        </h2>

        <div class="max-w-xl mx-auto bg-white rounded-xl shadow-2xl overflow-hidden mt-10">

            <div class="p-8">
                <div class="text-center mb-6">
                    <i class="fas fa-pen-nib text-5xl text-indigo-500 mb-3"></i>
                    <h3 class="text-2xl font-semibold text-gray-800">Definisikan Tujuan Utama</h3>
                    <p class="text-gray-500 mt-1">Langkah awal penting: Apa yang ingin Anda putuskan?</p>
                </div>

                <form id="startDecisionForm" method="POST" action="{{ route('decision.create_purpose') }}">
                    @csrf

                    <div class="form-group mb-6">
                        <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">
                            Tujuan Keputusan
                        </label>
                        <input type="text" id="purpose" name="purpose"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                            placeholder="Masukkan tujuan pengambilan keputusan" required>
                        @error('purpose')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full flex justify-center items-center px-4 py-3 border border-transparent text-base font-medium rounded-lg shadow-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-right mr-2"></i> Lanjutkan ke Kriteria
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
