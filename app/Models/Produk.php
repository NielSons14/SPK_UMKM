<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Produk extends Model
{
    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'c1_penjualan',
        'c2_keuntungan',
        'c3_rating',
        'c4_frekuensi',
        'c5_biaya_produksi'
    ];
}
