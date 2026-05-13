<x-app-layout>

    <div class="p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Data Produk
            </h1>

            @if(session('success'))

            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>

            @endif

            <a href="{{ route('produk.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                + Tambah Produk
            </a>

        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr class="text-left text-gray-600">

                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama Produk</th>
                        <th class="p-3">C1</th>
                        <th class="p-3">C2</th>
                        <th class="p-3">C3</th>
                        <th class="p-3">C4</th>
                        <th class="p-3">C5</th>
                        <th class="p-3 text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($produks as $p)

                    <tr class="border-t hover:bg-gray-50 transition">

                        <td class="p-3">
                            {{ $produk->kode_produk }}
                        </td>

                        <td class="p-3 font-medium">
                            {{ $produk->nama_produk }}
                        </td>

                        <td class="p-3">
                            {{ $produk->c1_penjualan }}
                        </td>

                        <td class="p-3">
                            Rp. {{ $produk->c2_keuntungan }}
                        </td>

                        <td class="p-3">
                            ⭐ {{ $produk->c3_rating }}
                        </td>

                        <td class="p-3">
                            {{ $produk->c4_frekuensi }}
                        </td>

                        <td class="p-3">
                            Rp. {{ $produk->c5_biaya_produksi }}
                        </td>

                        <td class="p-3 text-center space-x-2">

                            <a href="{{ route('produk.edit',$p->id) }}"
                                class="bg-yellow-400 px-3 py-1 rounded text-white hover:bg-yellow-500">
                                Edit
                            </a>

                            <form action="{{ route('produk.destroy',$p->id) }}" method="POST" class="inline">

                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                    class="bg-red-500 px-3 py-1 rounded text-white hover:bg-red-600">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>