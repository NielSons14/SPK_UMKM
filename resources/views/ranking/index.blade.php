<x-app-layout>

    <div class="p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-3xl font-bold text-gray-800">
                Hasil Ranking SPK MAUT
            </h1>

            <a href="{{ route('ranking.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">

                Download PDF

            </a>

        </div>

        <div class="bg-white shadow rounded-xl overflow-hidden">

            <table class="w-full border">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="border p-4">Ranking</th>
                        <th class="border p-4">Produk</th>
                        <th class="border p-4">Skor</th>
                        <th class="border p-4">Status</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($hasil as $index => $item)

                    <tr class="hover:bg-gray-50 transition">

                        <td class="border p-4 font-bold text-center">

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

                        <td class="border p-4 font-semibold">

                            {{ $item['produk'] }}

                        </td>

                        <td class="border p-4 text-blue-700 font-bold">

                            {{ $item['skor'] }}

                        </td>

                        <td class="border p-4">

                            @if($index == 0)

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Produk Terbaik
                            </span>

                            @else

                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                Alternatif
                            </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>