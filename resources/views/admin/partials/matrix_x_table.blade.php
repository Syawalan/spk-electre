<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
        {{-- Header Tabel --}}
        <thead class="bg-gray-50">
            <tr>
                <th
                    class="px-3 py-3 text-left text-xs font-medium text-gray-800 uppercase tracking-wider border-r border-gray-300">
                    Alternatif
                </th>
                {{-- Kriteria sebagai kolom header --}}
                @foreach ($questionnaire->criteria as $criterion)
                    <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        {{ $criterion->name }} (W: {{ $criterion->weight }})
                    </th>
                @endforeach
            </tr>
        </thead>

        {{-- Body Tabel --}}
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach ($questionnaire->alternatives as $alternative)
                <tr>
                    {{-- Nama Alternatif --}}
                    <td
                        class="px-3 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 border-r border-gray-300 bg-gray-50">
                        {{ $alternative->name }}
                    </td>

                    {{-- Nilai Matriks X --}}
                    @foreach ($questionnaire->criteria as $criterion)
                        @php
                            // Cari jawaban yang sesuai untuk kombinasi Alternatif dan Kriteria ini
                            $answer = $questionnaire->answers
                                ->where('alternative_id', $alternative->id)
                                ->where('criterion_id', $criterion->id)
                                ->first();

                            // Ambil nilai, atau tampilkan N/A jika tidak ditemukan
                            $value = $answer->value ?? 'N/A';

                            // Styling untuk memudahkan visualisasi
                            $cellClass = 'px-3 py-4 whitespace-nowrap text-sm text-center ';
                            if ($value !== 'N/A') {
                                $cellClass .= 'text-gray-900 font-medium';
                            } else {
                                $cellClass .= 'text-red-500 italic';
                            }
                        @endphp

                        <td class="{{ $cellClass }}">
                            {{ $value }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
