<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kriteria;
use Barryvdh\DomPDF\Facade\Pdf;

class RankingController extends Controller
{
    public function index()
    {
        $produks = Produk::all();
        $kriterias = Kriteria::all();

        $hasil = [];

        foreach ($produks as $produk) {

            $total = 0;

            foreach ($kriterias as $kriteria) {

                // Ambil nilai berdasarkan kode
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

                // Ambil semua nilai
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

                // Normalisasi
                if ($kriteria->tipe == 'benefit') {

                    $normalisasi = $max != 0
                        ? $nilai / $max
                        : 0;
                } else {

                    $normalisasi = $nilai != 0
                        ? $min / $nilai
                        : 0;
                }

                // Utility
                $utility = $normalisasi * $kriteria->bobot;

                $total += $utility;
            }

            $hasil[] = [
                'produk' => $produk->nama_produk,
                'skor' => round($total, 4)
            ];
        }

        // Sorting ranking
        usort($hasil, function ($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        return view('ranking.index', compact('hasil'));
    }

    public function perhitungan()
    {
        $produks = Produk::all();
        $kriterias = Kriteria::all();

        $matriks = [];
        $maxMin = [];
        $normalisasi = [];
        $utility = [];
        $ranking = [];

        /*
    |--------------------------------------------------------------------------
    | MATRKS KEPUTUSAN
    |--------------------------------------------------------------------------
    */

        foreach ($produks as $produk) {

            $matriks[$produk->kode_produk] = [

                'nama' => $produk->nama_produk,

                'C1' => $produk->c1_penjualan,
                'C2' => $produk->c2_keuntungan,
                'C3' => $produk->c3_rating,
                'C4' => $produk->c4_frekuensi,
                'C5' => $produk->c5_biaya_produksi,

            ];
        }

        /*
    |--------------------------------------------------------------------------
    | MAX & MIN
    |--------------------------------------------------------------------------
    */

        foreach ($kriterias as $kriteria) {

            $kode = $kriteria->kode_kriteria;

            $values = collect($matriks)->pluck($kode);

            $maxMin[$kode] = [

                'max' => $values->max(),
                'min' => $values->min()

            ];
        }

        /*
    |--------------------------------------------------------------------------
    | NORMALISASI
    |--------------------------------------------------------------------------
    */

        foreach ($produks as $produk) {

            $kodeProduk = $produk->kode_produk;

            foreach ($kriterias as $kriteria) {

                $kode = $kriteria->kode_kriteria;

                $nilai = $matriks[$kodeProduk][$kode];

                $max = $maxMin[$kode]['max'];
                $min = $maxMin[$kode]['min'];

                if ($kriteria->tipe == 'benefit') {

                    $hasilNormalisasi = $max != 0
                        ? $nilai / $max
                        : 0;
                } else {

                    $hasilNormalisasi = $nilai != 0
                        ? $min / $nilai
                        : 0;
                }

                $normalisasi[$kodeProduk][$kode] =
                    round($hasilNormalisasi, 4);
            }
        }

        /*
    |--------------------------------------------------------------------------
    | UTILITY
    |--------------------------------------------------------------------------
    */

        foreach ($produks as $produk) {

            $kodeProduk = $produk->kode_produk;

            $total = 0;

            foreach ($kriterias as $kriteria) {

                $kode = $kriteria->kode_kriteria;

                $hasilUtility =
                    $normalisasi[$kodeProduk][$kode]
                    * $kriteria->bobot;

                $utility[$kodeProduk][$kode] =
                    round($hasilUtility, 4);

                $total += $hasilUtility;
            }

            $ranking[] = [

                'kode' => $kodeProduk,
                'nama' => $produk->nama_produk,
                'skor' => round($total, 4)

            ];
        }

        /*
    |--------------------------------------------------------------------------
    | SORTING RANKING
    |--------------------------------------------------------------------------
    */

        usort($ranking, function ($a, $b) {

            return $b['skor'] <=> $a['skor'];
        });

        return view('ranking.perhitungan', compact(

            'matriks',
            'maxMin',
            'normalisasi',
            'utility',
            'ranking',
            'kriterias'

        ));
    }

    public function exportPdf()
    {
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

        $pdf = Pdf::loadView('ranking.pdf', compact('hasil'));

        return $pdf->download('ranking-maut.pdf');
    }
}
