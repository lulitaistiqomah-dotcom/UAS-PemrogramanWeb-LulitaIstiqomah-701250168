@extends('layouts.app')

@section('content')
<h4>Catat Transaksi</h4>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('transaksi.store') }}" method="POST" class="card card-body">
    @csrf

    <div class="mb-3">
        <label>Barang</label>
        <select name="barang_id" class="form-select">
            <option value="">-- Pilih Barang --</option>
            @foreach($barangs as $b)
                <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                    {{ $b->nama }} (stok: {{ $b->stok }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Jenis Transaksi</label>
        <select name="jenis" class="form-select">
            <option value="masuk">Barang Masuk</option>
            <option value="keluar">Barang Keluar</option>
            <option value="rusak">Barang Rusak</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" name="jumlah" value="{{ old('jumlah') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Keterangan (opsional)</label>
        <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>
</form>
@endsection