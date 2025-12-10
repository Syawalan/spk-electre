@php
    // Pastikan matriks adalah array dan alternatif adalah koleksi/array
    $matrix = $matrix ?? [];
    $alternatives = $alternatives ?? collect();
    $alternativeNames = $alternatives->pluck('name')->toArray();
    $matrixSize = count($alternativeNames);
@endphp

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
        {{-- Header: Alternatif (A1, A2, ...) --}}
        <thead class="bg-gray-50">
            <tr>
                <th
                    class="px-3 py-3 text-left text-xs font-medium text-gray-800 uppercase tracking-wider border-r border-gray-300">
                    A vs B
                </th>
                @foreach ($alternativeNames as $altName)
                    <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        {{ $altName }} (B)
                    </th>
                @endforeach
            </tr>
        </thead>

        {{-- Body: Baris (A) --}}
        <tbody class="bg-white divide-y divide-gray-200">
            @for ($i = 0; $i < $matrixSize; $i++)
                <tr>
                    {{-- Header Baris (Alternatif A) --}}
                    <td
                        class="px-3 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 border-r border-gray-300 bg-gray-50">
                        {{ $alternativeNames[$i] }} (A)
                    </td>

                    {{-- Nilai Matriks --}}
                    @for ($j = 0; $j < $matrixSize; $j++)
                        @php
                            $value = $matrix[$i][$j] ?? 'N/A';

                            // Format angka sesuai permintaan (float atau int)
                            if ($format === 'float' && is_numeric($value)) {
                                $displayValue = number_format($value, 4); // Tampilkan 4 desimal untuk matriks C dan D
                            } elseif ($format === 'int' && is_numeric($value)) {
                                $displayValue = (int) $value; // Tampilkan bilangan bulat untuk matriks E
                            } else {
                                $displayValue = $value;
                            }

                            // Matriks diagonal (A vs A) biasanya diwarnai berbeda atau diisi strip
                            $cellClass = 'px-3 py-4 whitespace-nowrap text-sm text-center ';
                            if ($i === $j) {
                                $cellClass .= 'bg-gray-100 text-gray-500 italic';
                                $displayValue = '-';
                            } else {
                                $cellClass .= 'text-gray-800';
                            }
                        @endphp

                        <td class="{{ $cellClass }}">
                            {{ $displayValue }}
                        </td>
                    @endfor
                </tr>
            @endfor
        </tbody>
    </table>
</div>
