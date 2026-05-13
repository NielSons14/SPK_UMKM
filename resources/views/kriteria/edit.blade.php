<x-app-layout>

    <div class="p-6 max-w-xl">

        <h1 class="text-2xl font-bold mb-6">
            Edit Kriteria
        </h1>

        <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST" class="space-y-4">

            @csrf
            @method('PUT')

            <!-- Nama Kriteria -->
            <div>
                <label class="block mb-1 font-medium">
                    Nama Kriteria
                </label>

                <input type="text" name="nama_kriteria" value="{{ $kriteria->nama_kriteria }}"
                    class="w-full border rounded-lg p-2" required>
            </div>

            <!-- Bobot -->
            <div>
                <label class="block mb-1 font-medium">
                    Bobot
                </label>

                <input type="number" step="0.01" name="bobot" value="{{ $kriteria->bobot }}"
                    class="w-full border rounded-lg p-2" required>
            </div>

            <!-- Tipe -->
            <div>
                <label class="block mb-1 font-medium">
                    Tipe
                </label>

                <select name="tipe" class="w-full border rounded-lg p-2">

                    <option value="benefit" {{ $kriteria->tipe == 'benefit' ? 'selected' : '' }}>
                        Benefit (Semakin besar semakin baik)
                    </option>

                    <option value="cost" {{ $kriteria->tipe == 'cost' ? 'selected' : '' }}>
                        Cost (Semakin kecil semakin baik)
                    </option>

                </select>
            </div>

            <!-- Tombol -->
            <div class="flex gap-3 pt-4">

                <button type="submit"
                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                    Update
                </button>

                <a href="{{ route('kriteria.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-app-layout>