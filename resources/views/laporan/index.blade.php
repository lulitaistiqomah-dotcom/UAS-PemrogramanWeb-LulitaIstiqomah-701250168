@extends('layouts.app')

@section('content')
<h4 class="mb-3">Laporan Inventaris</h4>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-body text-center">
            <small>Jenis Barang</small>
            <h3>{{ $totalJenis }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body text-center">
            <small>Total Stok</small>
            <h3>{{ $totalStok }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body text-center">
            <small>Total Nilai</small>
            <h3>Rp {{ number_format($totalNilai, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-body text-center bg-success text-white">
            <small>Total Barang Masuk</small>
            <h3>{{ $jumlahMasuk }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body text-center bg-primary text-white">
            <small>Total Barang Keluar</small>
            <h3>{{ $jumlahKeluar }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body text-center bg-danger text-white">
            <small>Total Barang Rusak</small>
            <h3>{{ $jumlahRusak }}</h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <h5>Barang Habis</h5>
        <ul class="list-group mb-3">
            @forelse($barangHabis as $b)
                <li class="list-group-item list-group-item-danger">{{ $b->nama }}</li>
            @empty
                <li class="list-group-item">Tidak ada</li>
            @endforelse
        </ul>
    </div>
    <div class="col-md-6">
        <h5>Barang Menipis</h5>
        <ul class="list-group mb-3">
            @forelse($barangMenipis as $b)
                <li class="list-group-item list-group-item-warning">
                    {{ $b->nama }} (sisa {{ $b->stok }}, minimum {{ $b->stok_minimum }})
                </li>
            @empty
                <li class="list-group-item">Tidak ada</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection