<x-app-layout>

    <div class="p-6 space-y-10">

        <!-- JUDUL -->
        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Detail Perhitungan MAUT
            </h1>

            <p class="text-gray-500 mt-1">
                Proses perhitungan metode MAUT secara lengkap
            </p>

        </div>

        <!-- MATRKS -->
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-xl font-bold mb-4">
                Matriks Keputusan
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full border">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="border p-3">Kode</th>
                            <th class="border p-3">Produk</th>

                            @foreach($kriterias as $kriteria)

                            <th class="border p-3">
                                {{ $kriteria->kode_kriteria }}
                            </th>

                            @endforeach

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($matriks as $kode => $item)

                        <tr>

                            <td class="border p-3 font-bold">
                                {{ $kode }}
                            </td>

                            <td class="border p-3">
                                {{ $item['nama'] }}
                            </td>

                            <td class="border p-3">{{ $item['C1'] }}</td>
                            <td class="border p-3">{{ $item['C2'] }}</td>
                            <td class="border p-3">{{ $item['C3'] }}</td>
                            <td class="border p-3">{{ $item['C4'] }}</td>
                            <td class="border p-3">{{ $item['C5'] }}</td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <!-- MAX MIN -->
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-xl font-bold mb-4">
                Nilai Max & Min
            </h2>

            <table class="w-full border">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="border p-3">Kriteria</th>
                        <th class="border p-3">Max</th>
                        <th class="border p-3">Min</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($maxMin as $kode => $item)

                    <tr>

                        <td class="border p-3 font-bold">
                            {{ $kode }}
                        </td>

                        <td class="border p-3">
                            {{ $item['max'] }}
                        </td>

                        <td class="border p-3">
                            {{ $item['min'] }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <!-- NORMALISASI -->
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-xl font-bold mb-4">
                Normalisasi
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full border">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="border p-3">Produk</th>

                            @foreach($kriterias as $kriteria)

                            <th class="border p-3">
                                {{ $kriteria->kode_kriteria }}
                            </th>

                            @endforeach

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($normalisasi as $kode => $item)

                        <tr>

                            <td class="border p-3 font-bold">
                                {{ $kode }}
                            </td>

                            <td class="border p-3">{{ $item['C1'] }}</td>
                            <td class="border p-3">{{ $item['C2'] }}</td>
                            <td class="border p-3">{{ $item['C3'] }}</td>
                            <td class="border p-3">{{ $item['C4'] }}</td>
                            <td class="border p-3">{{ $item['C5'] }}</td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <!-- UTILITY -->
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-xl font-bold mb-4">
                Perkalian Bobot (Utility)
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full border">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="border p-3">Produk</th>

                            @foreach($kriterias as $kriteria)

                            <th class="border p-3">
                                {{ $kriteria->kode_kriteria }}
                            </th>

                            @endforeach

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($utility as $kode => $item)

                        <tr>

                            <td class="border p-3 font-bold">
                                {{ $kode }}
                            </td>

                            <td class="border p-3">{{ $item['C1'] }}</td>
                            <td class="border p-3">{{ $item['C2'] }}</td>
                            <td class="border p-3">{{ $item['C3'] }}</td>
                            <td class="border p-3">{{ $item['C4'] }}</td>
                            <td class="border p-3">{{ $item['C5'] }}</td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <!-- RANKING -->
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-xl font-bold mb-4">
                Ranking Akhir
            </h2>

            <table class="w-full border">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="border p-3">Rank</th>
                        <th class="border p-3">Kode</th>
                        <th class="border p-3">Produk</th>
                        <th class="border p-3">Skor</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($ranking as $index => $item)

                    <tr>

                        <td class="border p-3 font-bold">

                            @if($index == 0)
                            🥇
                            @elseif($index == 1)
                            🥈
                            @elseif($index == 2)
                            🥉
                            @else
                            {{ $index + 1 }}
                            @endif

                        </td>

                        <td class="border p-3">
                            {{ $item['kode'] }}
                        </td>

                        <td class="border p-3">
                            {{ $item['nama'] }}
                        </td>

                        <td class="border p-3 font-bold text-blue-700">
                            {{ $item['skor'] }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>