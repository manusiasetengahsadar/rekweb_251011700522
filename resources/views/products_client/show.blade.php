<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk - {{ $product['name'] ?? 'Produk' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-detail-img {
            width: 100%;
            max-width: 320px;
            height: 320px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
        .product-detail-empty {
            width: 100%;
            max-width: 320px;
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: 1px dashed #ced4da;
            background-color: #f8f9fa;
            color: #6c757d;
        }
    </style>
</head>
<body class="container mt-5">

    @php
        $id          = $product['id'] ?? null;
        $name        = $product['name'] ?? ($product['nama'] ?? '-');
        $description = $product['description'] ?? ($product['deskripsi'] ?? '-');
        $price       = (float) ($product['price'] ?? ($product['harga'] ?? 0));
        $stock       = (int) ($product['stock'] ?? ($product['stok'] ?? 0));
        $rawImage    = $product['image'] ?? ($product['image_url'] ?? ($product['gambar'] ?? null));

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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail Produk</h3>
        <a href="{{ route('client.products.index') }}" class="btn btn-secondary">← Kembali ke Katalog</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-4 align-items-start">
                <div class="col-md-4 text-center">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $name }}" class="product-detail-img">
                    @else
                        <div class="product-detail-empty mx-auto">Tidak ada gambar</div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h4 class="fw-bold mb-2">{{ $name }}</h4>
                    @if ($id)
                        <p class="text-muted mb-3">ID Produk: #{{ $id }}</p>
                    @endif

                    <table class="table table-borderless w-auto mb-3">
                        <tr>
                            <th class="ps-0 text-muted">Harga</th>
                            <td class="fw-semibold fs-5 text-primary">Rp {{ number_format($price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th class="ps-0 text-muted">Stok</th>
                            <td>
                                {{ $stock }}
                                @if ($stock <= 0)
                                    <span class="badge bg-danger ms-1">Habis</span>
                                @elseif ($stock <= 5)
                                    <span class="badge bg-warning text-dark ms-1">Menipis</span>
                                @else
                                    <span class="badge bg-success ms-1">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <div class="mb-4">
                        <div class="fw-semibold mb-1">Deskripsi Produk</div>
                        <p class="text-secondary mb-0">{{ $description ?: '-' }}</p>
                    </div>

                    @if ($id)
                        <div class="d-flex gap-2">
                            <a href="{{ route('client.products.edit', $id) }}" class="btn btn-warning">Edit Produk</a>
                            <form action="{{ route('client.products.destroy', $id) }}" method="POST"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus Produk</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>