<x-app-layout>

    <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

    <form action="{{ route('produk.update',$produk->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="border w-full p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ $produk->harga }}" class="border w-full p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Jumlah Terjual</label>
            <input type="number" name="jumlah_terjual" value="{{ $produk->jumlah_terjual }}"
                class="border w-full p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" value="{{ $produk->stok }}" class="border w-full p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Rating</label>
            <input type="number" step="0.1" name="rating" value="{{ $produk->rating }}"
                class="border w-full p-2 rounded">
        </div>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</x-app-layout>