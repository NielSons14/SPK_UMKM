<x-app-layout>

    <div class="p-6 space-y-8">

        <!-- HEADER -->
        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Dashboard SPK MAUT
            </h1>

            <p class="text-gray-500 mt-1">
                Sistem Pendukung Keputusan Produk Terbaik Metode MAUT
            </p>

        </div>

        <!-- CARD -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Total Produk -->
            <div class="bg-white shadow rounded-2xl p-6">

                <div class="text-sm text-gray-500">
                    Total Produk
                </div>

                <div class="text-3xl font-bold text-blue-700 mt-2">
                    {{ $totalProduk }}
                </div>

            </div>

            <!-- Total Kriteria -->
            <div class="bg-white shadow rounded-2xl p-6">

                <div class="text-sm text-gray-500">
                    Total Kriteria
                </div>

                <div class="text-3xl font-bold text-green-700 mt-2">
                    {{ $totalKriteria }}
                </div>

            </div>

            <!-- Produk Terbaik -->
            <div class="bg-white shadow rounded-2xl p-6">

                <div class="text-sm text-gray-500">
                    Produk Terbaik
                </div>

                <div class="text-xl font-bold text-yellow-600 mt-2">
                    🏆 {{ $produkTerbaik }}
                </div>

            </div>

            <!-- Metode -->
            <div class="bg-white shadow rounded-2xl p-6">

                <div class="text-sm text-gray-500">
                    Metode
                </div>

                <div class="text-2xl font-bold text-purple-700 mt-2">
                    MAUT
                </div>

            </div>

        </div>

        <!-- TOP RANKING -->
        <div class="bg-white shadow rounded-2xl p-6">

            <h2 class="text-2xl font-bold mb-6">
                Top Ranking Produk
            </h2>

            <div class="space-y-4">

                @foreach(array_slice($hasil, 0, 3) as $index => $item)

                <div class="flex items-center justify-between border rounded-xl p-4 hover:bg-gray-50 transition">

                    <div class="flex items-center gap-4">

                        <div class="text-2xl">

                            @if($index == 0)

                            🥇

                            @elseif($index == 1)

                            🥈

                            @else

                            🥉

                            @endif

                        </div>

                        <div>

                            <div class="font-bold text-lg">
                                {{ $item['produk'] }}
                            </div>

                            <div class="text-gray-500 text-sm">
                                Skor MAUT
                            </div>

                        </div>

                    </div>

                    <div class="text-xl font-bold text-blue-700">

                        {{ $item['skor'] }}

                    </div>

                </div>

                @endforeach

            </div>

        </div>
        <!-- CHART -->
        <div class="bg-white shadow rounded-2xl p-6">

            <h2 class="text-2xl font-bold mb-6">
                Grafik Ranking Produk
            </h2>

            <canvas id="rankingChart"></canvas>

        </div>

        <!-- INFO -->
        <div class="bg-white shadow rounded-2xl p-6">

            <h2 class="text-2xl font-bold mb-4">
                Informasi Sistem
            </h2>

            <div class="space-y-2 text-gray-700">

                <p>
                    ✅ Metode yang digunakan:
                    <strong>MAUT (Multi Attribute Utility Theory)</strong>
                </p>

                <p>
                    ✅ Sistem mendukung penilaian Benefit & Cost
                </p>

                <p>
                    ✅ Perhitungan dilakukan otomatis:
                    Normalisasi → Utility → Ranking
                </p>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
    const ctx = document.getElementById('rankingChart');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: [

                @foreach($hasil as $item)

                '{{ $item["produk"] }}',

                @endforeach

            ],

            datasets: [{

                label: 'Skor MAUT',

                data: [

                    @foreach($hasil as $item)

                    {
                        {
                            $item["skor"]
                        }
                    },

                    @endforeach

                ],

                borderWidth: 1

            }]
        },

        options: {

            responsive: true,

            plugins: {

                legend: {

                    display: true

                }

            },

            scales: {

                y: {

                    beginAtZero: true

                }

            }

        }

    });
    </script>

</x-app-layout>