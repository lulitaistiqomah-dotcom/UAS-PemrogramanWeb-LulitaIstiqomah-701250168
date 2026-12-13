<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        $totalNilai = 0;
        $totalStok = 0;
        $barangMenipis = [];
        $barangHabis = [];

        foreach ($barangs as $b) {
            $totalNilai += $b->harga * $b->stok;
            $totalStok += $b->stok;

            if ($b->stok == 0) {
                $barangHabis[] = $b;
            } elseif ($b->stok <= $b->stok_minimum) {
                $barangMenipis[] = $b;
            }
        }

        // Hitung jumlah transaksi per jenis
        $jumlahMasuk = 0;
        $jumlahKeluar = 0;
        $jumlahRusak = 0;

        foreach (Transaksi::all() as $t) {
            switch ($t->jenis) {
                case 'masuk':
                    $jumlahMasuk += $t->jumlah;
                    break;
                case 'keluar':
                    $jumlahKeluar += $t->jumlah;
                    break;
                case 'rusak':
                    $jumlahRusak += $t->jumlah;
                    break;
            }
        }

        return view('laporan.index', [
            'totalJenis' => count($barangs),
            'totalStok' => $totalStok,
            'totalNilai' => $totalNilai,
            'barangMenipis' => $barangMenipis,
            'barangHabis' => $barangHabis,
            'jumlahMasuk' => $jumlahMasuk,
            'jumlahKeluar' => $jumlahKeluar,
            'jumlahRusak' => $jumlahRusak,
        ]);
    }
}