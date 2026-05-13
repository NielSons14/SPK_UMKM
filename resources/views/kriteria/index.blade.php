<x-app-layout>

    <div class="p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Data Kriteria
            </h1>

            <a href="{{ route('kriteria.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                + Tambah Kriteria
            </a>

        </div>

        <!-- Card Table -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100 text-gray-700">

                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Kode</th>
                        <th class="p-4 text-left">Nama Kriteria</th>
                        <th class="p-4 text-left">Bobot</th>
                        <th class="p-4 text-left">Tipe</th>
                        <th class="p-4 text-left">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($kriterias as $index => $kriteria)

                    <tr class="border-t hover:bg-gray-50 transition">

                        <td class="p-4">
                            {{ $index + 1 }}
                        </td>

                        <td class="p-4">
                            {{ $kriteria->kode_kriteria }}
                        </td>

                        <td class="p-4 font-semibold">
                            {{ $kriteria->nama_kriteria }}
                        </td>

                        <td class="p-4">
                            {{ $kriteria->bobot }}
                        </td>

                        <td class="p-4">

                            @if($kriteria->tipe == 'benefit')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Benefit
                            </span>

                            @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Cost
                            </span>

                            @endif

                        </td>

                        <td class="p-4 flex gap-2">

                            <a href="{{ route('kriteria.edit', $kriteria->id) }}"
                                class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                Edit
                            </a>

                            <form action="{{ route('kriteria.destroy', $kriteria->id) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Yakin ingin menghapus?')"
                                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center p-6 text-gray-500">
                            Belum ada data kriteria
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>