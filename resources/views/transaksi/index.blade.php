@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Riwayat Transaksi</h4>
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary">+ Catat Transaksi</a>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>#</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transaksis as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $t->barang->nama }}</td>
                <td>
                    @if($t->jenis == 'masuk')
                        <span class="badge bg-success">Masuk</span>
                    @elseif($t->jenis == 'keluar')
                        <span class="badge bg-primary">Keluar</span>
                    @else
                        <span class="badge bg-danger">Rusak</span>
                    @endif
                </td>
                <td>{{ $t->jumlah }}</td>
                <td>{{ $t->keterangan ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada transaksi</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection