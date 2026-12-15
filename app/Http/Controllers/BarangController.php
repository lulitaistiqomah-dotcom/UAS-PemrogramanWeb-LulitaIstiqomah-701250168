<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        $totalNilai = 0;

        foreach ($barangs as $b) {
            $totalNilai += $b->harga * $b->stok;


            switch (true) {
                case $b->stok == 0:
                    $b->status = 'Habis';
                    $b->warna = 'danger';
                    break;
                case $b->stok <= $b->stok_minimum:
                    $b->status = 'Menipis';
                    $b->warna = 'warning';
                    break;
                default:
                    $b->status = 'Aman';
                    $b->warna = 'success';
            }
        }

        return view('barang.index', compact('barangs', 'totalNilai'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:barangs,kode',
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang dihapus');
    }
}