<x-app-layout>

    <div class="p-6 max-w-2xl">

        <h1 class="text-2xl font-bold mb-6">
            Tambah Kriteria
        </h1>

        <form action="{{ route('kriteria.store') }}" method="POST" class="space-y-4">

            @csrf

            <!-- Kode -->
            <div>
                <label class="block mb-1 font-medium">
                    Kode Kriteria
                </label>

                <select name="kode_kriteria" class="w-full border rounded-lg p-2" required>

                    <option value="">-- Pilih Kode --</option>

                    <option value="C1">C1</option>
                    <option value="C2">C2</option>
                    <option value="C3">C3</option>
                    <option value="C4">C4</option>
                    <option value="C5">C5</option>

                </select>

            </div>

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium">
                    Nama Kriteria
                </label>

                <input type="text" name="nama_kriteria" class="w-full border rounded-lg p-2" required>
            </div>

            <!-- Bobot -->
            <div>
                <label class="block mb-1 font-medium">
                    Bobot
                </label>

                <input type="number" step="0.01" name="bobot" class="w-full border rounded-lg p-2" required>
            </div>

            <!-- Tipe -->
            <div>
                <label class="block mb-1 font-medium">
                    Tipe
                </label>

                <select name="tipe" class="w-full border rounded-lg p-2" required>

                    <option value="benefit">
                        Benefit
                    </option>

                    <option value="cost">
                        Cost
                    </option>

                </select>

            </div>

            <!-- Tombol -->
            <div class="pt-4 flex gap-3">

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Simpan
                </button>

                <a href="{{ route('kriteria.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-app-layout>