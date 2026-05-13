<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kriteria;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalKriteria = Kriteria::count();

        $produks = Produk::all();
        $kriterias = Kriteria::all();

        $hasil = [];

        foreach ($produks as $produk) {

            $total = 0;

            foreach ($kriterias as $kriteria) {

                switch ($kriteria->kode_kriteria) {

                    case 'C1':
                        $nilai = $produk->c1_penjualan;
                        break;

                    case 'C2':
                        $nilai = $produk->c2_keuntungan;
                        break;

                    case 'C3':
                        $nilai = $produk->c3_rating;
                        break;

                    case 'C4':
                        $nilai = $produk->c4_frekuensi;
                        break;

                    case 'C5':
                        $nilai = $produk->c5_biaya_produksi;
                        break;

                    default:
                        $nilai = 0;
                }

                $allValues = Produk::all()->map(function ($item) use ($kriteria) {

                    switch ($kriteria->kode_kriteria) {

                        case 'C1':
                            return $item->c1_penjualan;

                        case 'C2':
                            return $item->c2_keuntungan;

                        case 'C3':
                            return $item->c3_rating;

                        case 'C4':
                            return $item->c4_frekuensi;

                        case 'C5':
                            return $item->c5_biaya_produksi;

                        default:
                            return 0;
                    }
                });

                $max = $allValues->max();
                $min = $allValues->min();

                if ($kriteria->tipe == 'benefit') {

                    $normalisasi = $max != 0
                        ? $nilai / $max
                        : 0;
                } else {

                    $normalisasi = $nilai != 0
                        ? $min / $nilai
                        : 0;
                }

                $utility = $normalisasi * $kriteria->bobot;

                $total += $utility;
            }

            $hasil[] = [

                'produk' => $produk->nama_produk,
                'skor' => round($total, 4)

            ];
        }

        usort($hasil, function ($a, $b) {

            return $b['skor'] <=> $a['skor'];
        });

        $produkTerbaik = $hasil[0]['produk'] ?? '-';

        return view('dashboard', compact(

            'totalProduk',
            'totalKriteria',
            'produkTerbaik',
            'hasil'

        ));
    }
}
