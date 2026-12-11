<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk (Konsumsi API)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-thumb {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
        .product-thumb-empty {
            width: 64px;
            height: 64px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: 1px dashed #ced4da;
            background-color: #f8f9fa;
            color: #6c757d;
            font-size: 12px;
        }
    </style>
</head>
<body class="container mt-5">

    @php
        $storageLinkReady = file_exists(public_path('storage'));
        $pesanError = $error ?? session('error');
    @endphp

    @if (! $storageLinkReady)
        <div class="alert alert-warning">
            Symlink <code>public/storage</code> belum ada. Jalankan <code>php artisan storage:link</code> di terminal agar gambar produk tampil.
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Produk (Dari REST API)</h3>
        <a href="{{ route('client.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('client.products.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk...">
        <button class="btn btn-outline-secondary">Cari</button>
        @if (request()->filled('search'))
            <a href="{{ route('client.products.index') }}" class="btn btn-outline-dark">Reset</a>
        @endif
    </form>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- $error dari view(), session('error') dari redirect/back --}}
    @if ($pesanError)
        <div class="alert alert-danger">{{ $pesanError }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $item)
                @php
                    $id          = $item['id'] ?? null;
                    $name        = $item['name'] ?? ($item['nama'] ?? '-');
                    $description = $item['description'] ?? ($item['deskripsi'] ?? '-');
                    $price       = (float) ($item['price'] ?? ($item['harga'] ?? 0));
                    $stock       = (int) ($item['stock'] ?? ($item['stok'] ?? 0));
                    $rawImage    = $item['image'] ?? ($item['image_url'] ?? ($item['gambar'] ?? null));

                    if (!empty($rawImage) && \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])) {
                        $imageUrl = $rawImage;
                    } elseif (!empty($rawImage)) {
                        $cleanPath = ltrim($rawImage, '/');
                        $cleanPath = \Illuminate\Support\Str::startsWith($cleanPath, 'storage/')
                            ? \Illuminate\Support\Str::after($cleanPath, 'storage/')
                            : $cleanPath;
                        $imageUrl = asset('storage/' . $cleanPath);
                    } else {
                        $imageUrl = null;
                    }
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-center">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $name }}" class="product-thumb">
                        @else
                            <div class="product-thumb-empty">N/A</div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $name }}</div>
                        @if ($id)
                            <small class="text-muted">ID: #{{ $id }}</small>
                        @endif
                    </td>
                    <td>{{ $description ?: '-' }}</td>
                    <td>Rp {{ number_format($price, 0, ',', '.') }}</td>
                    <td>
                        {{ $stock }}
                        @if ($stock <= 0)
                            <span class="badge bg-danger ms-1">Habis</span>
                        @elseif ($stock <= 5)
                            <span class="badge bg-warning text-dark ms-1">Menipis</span>
                        @endif
                    </td>
                    <td>
                        @if ($id)
                            <a href="{{ route('client.products.show', $id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            <a href="{{ route('client.products.edit', $id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('client.products.destroy', $id) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Data produk kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>