<x-app-layout>

    <div class="p-6 max-w-3xl">

        <h1 class="text-2xl font-bold mb-6">
            Tambah Data Produk
        </h1>

        <form action="{{ route('produk.store') }}" method="POST" class="space-y-4">

            @csrf

            <div class="grid grid-cols-2 gap-4">

                <!-- Kode -->
                <div>
                    <label class="block mb-1 font-medium">
                        Kode Produk
                    </label>

                    <input type="text" name="kode_produk" class="w-full border rounded-lg p-2" placeholder="A001"
                        required>
                </div>

                <!-- Nama -->
                <div>
                    <label class="block mb-1 font-medium">
                        Nama Produk
                    </label>

                    <input type="text" name="nama_produk" class="w-full border rounded-lg p-2" required>
                </div>

                <!-- C1 -->
                <div>
                    <label class="block mb-1 font-medium">
                        C1 - Jumlah Penjualan
                    </label>

                    <input type="number" name="c1_penjualan" class="w-full border rounded-lg p-2" required>
                </div>

                <!-- C2 -->
                <div>
                    <label class="block mb-1 font-medium">
                        C2 - Keuntungan
                    </label>

                    <input type="number" name="c2_keuntungan" class="w-full border rounded-lg p-2" required>
                </div>

                <!-- C3 -->
                <div>
                    <label class="block mb-1 font-medium">
                        C3 - Rating
                    </label>

                    <input type="number" name="c3_rating" class="w-full border rounded-lg p-2" required>
                </div>

                <!-- C4 -->
                <div>
                    <label class="block mb-1 font-medium">
                        C4 - Frekuensi
                    </label>

                    <input type="number" name="c4_frekuensi" class="w-full border rounded-lg p-2" required>
                </div>

                <!-- C5 -->
                <div>
                    <label class="block mb-1 font-medium">
                        C5 - Biaya Produksi
                    </label>

                    <input type="number" name="c5_biaya_produksi" class="w-full border rounded-lg p-2" required>
                </div>

            </div>

            <div class="pt-4 flex gap-3">

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Simpan
                </button>

                <a href="{{ route('produk.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-app-layout>