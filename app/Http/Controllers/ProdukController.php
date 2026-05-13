<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::all();
        return view('produk.index', compact('produks'));
    }

    public function store(Request $request)
    {
        Produk::create([

            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,

            'c1_penjualan' => $request->c1_penjualan,
            'c2_keuntungan' => $request->c2_keuntungan,
            'c3_rating' => $request->c3_rating,
            'c4_frekuensi' => $request->c4_frekuensi,
            'c5_biaya_produksi' => $request->c5_biaya_produksi,

        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk berhasil ditambahkan');
    }

    public function create()
    {
        return view('produk.create');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $produk->update($request->all());

        return redirect()->route('produk.index');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        $produk->delete();

        return redirect()->route('produk.index');
    }
}
