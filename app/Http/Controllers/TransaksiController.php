<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('barang')->latest()->get();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $barangs = Barang::all();

        return view('transaksi.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jenis' => 'required|in:masuk,keluar,rusak',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::find($data['barang_id']);

        // VALIDASI: stok tidak boleh minus
        if ($data['jenis'] != 'masuk' && $data['jumlah'] > $barang->stok) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak cukup! Stok ' . $barang->nama . ' hanya ' . $barang->stok);
        }

        // SWITCH-CASE: tentukan stok bertambah atau berkurang
        switch ($data['jenis']) {
            case 'masuk':
                $barang->stok += $data['jumlah'];
                break;
            case 'keluar':
            case 'rusak':
                $barang->stok -= $data['jumlahh'];
                break;
        }

        $barang->save();
        Transaksi::create($data);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dicatat');
    }
}