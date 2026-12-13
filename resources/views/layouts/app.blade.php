<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Inventaris Barang</span>
            <div>
                <a class="btn btn-sm btn-outline-light" href="{{ route('barang.index') }}">Barang</a>
                <a class="btn btn-sm btn-outline-light" href="{{ route('transaksi.index') }}">Transaksi</a>
                <a class="btn btn-sm btn-outline-light" href="{{ route('laporan.index') }}">Laporan</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>