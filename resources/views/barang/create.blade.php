@extends('layouts.app')

@section('content')
<h4>Tambah Barang</h4>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('barang.store') }}" method="POST" class="card card-body">
    @csrf

    @foreach(['kode' => 'Kode', 'nama' => 'Nama', 'kategori' => 'Kategori'] as $field => $label)
        <div class="mb-3">
            <label>{{ $label }}</label>
            <input type="text" name="{{ $field }}" value="{{ old($field) }}" class="form-control">
        </div>
    @endforeach

    @foreach(['harga' => 'Harga', 'stok' => 'Stok Awal', 'stok_minimum' => 'Stok Minimum'] as $field => $label)
        <div class="mb-3">
            <label>{{ $label }}</label>
            <input type="number" name="{{ $field }}" value="{{ old($field) }}" class="form-control">
        </div>
    @endforeach

    <button class="btn btn-success">Simpan</button>
</form>
@endsection