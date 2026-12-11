<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">
                    Dashboard Katalog Produk
                </h2>
                <small class="text-muted">Ringkasan data real-time dari REST API</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('client.products.index') }}" class="btn btn-sm btn-outline-primary">Lihat Katalog Lengkap</a>
                <a href="{{ route('client.products.create') }}" class="btn btn-sm btn-primary">+ Tambah Produk</a>
            </div>
        </div>
    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .stat-card {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            transition: transform 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .product-thumb {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
        .product-thumb-empty {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: 1px dashed #ced4da;
            background-color: #f8f9fa;
            color: #6c757d;
            font-size: 11px;
        }
    </style>

    @php
        $pesanError = $error ?? session('error');
        $lowStockItems = array_filter($products ?? [], fn ($p) => (int) ($p['stock'] ?? 0) <= 5);
        $latestProducts = array_slice(array_reverse($products ?? []), 0, 5);
    @endphp

    <div class="py-6">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($pesanError)
                <div class="alert alert-danger">{{ $pesanError }}</div>
            @endif

            {{-- 4 Kartu Statistik --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small mb-1">Total Produk</div>
                            <div class="fs-3 fw-bold">{{ $totalProducts ?? 0 }}</div>
                            <small class="text-secondary">Item terdaftar di API</small>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small mb-1">Total Unit Stok</div>
                            <div class="fs-3 fw-bold text-primary">{{ $totalStock ?? 0 }}</div>
                            <small class="text-secondary">Akumulasi seluruh stok</small>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small mb-1">Stok Menipis / Habis</div>
                            <div class="fs-3 fw-bold {{ ($lowStockCount ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                                {{ $lowStockCount ?? 0 }}
                            </div>
                            <small class="text-secondary">Stok &le; 5 unit</small>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small mb-1">Estimasi Nilai Stok</div>
                            <div class="fs-5 fw-bold text-success">
                                Rp {{ number_format($totalValue ?? 0, 0, ',', '.') }}
                            </div>
                            <small class="text-secondary">Harga &times; stok tersedia</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                {{-- Produk Terbaru --}}
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Produk Terbaru</h5>
                            <a href="{{ route('client.products.index') }}" class="small text-decoration-none">Semua produk &rarr;</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Gambar</th>
                                            <th>Nama Produk</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($latestProducts as $item)
                                            @php
                                                $id       = $item['id'] ?? null;
                                                $name     = $item['name'] ?? ($item['nama'] ?? '-');
                                                $price    = (float) ($item['price'] ?? ($item['harga'] ?? 0));
                                                $stock    = (int) ($item['stock'] ?? ($item['stok'] ?? 0));
                                                $rawImage = $item['image'] ?? ($item['image_url'] ?? ($item['gambar'] ?? null));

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
                                                <td>
                                                    @if ($imageUrl)
                                                        <img src="{{ $imageUrl }}" alt="{{ $name }}" class="product-thumb">
                                                    @else
                                                        <div class="product-thumb-empty">N/A</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="fw-semibold">{{ $name }}</div>
                                                    @if ($id)
                                                        <small class="text-muted">#{{ $id }}</small>
                                                    @endif
                                                </td>
                                                <td>Rp {{ number_format($price, 0, ',', '.') }}</td>
                                                <td>{{ $stock }}</td>
                                                <td class="text-end">
                                                    @if ($id)
                                                        <a href="{{ route('client.products.show', $id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                                        <a href="{{ route('client.products.edit', $id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data produk.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Perhatian Stok Menipis --}}
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Perlu Perhatian Stok (&le; 5)</h5>
                        </div>
                        <div class="card-body">
                            @forelse ($lowStockItems as $lowItem)
                                @php
                                    $lowId    = $lowItem['id'] ?? null;
                                    $lowName  = $lowItem['name'] ?? ($lowItem['nama'] ?? '-');
                                    $lowStock = (int) ($lowItem['stock'] ?? ($lowItem['stok'] ?? 0));
                                @endphp
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <div>
                                        <div class="fw-semibold">{{ $lowName }}</div>
                                        <small class="{{ $lowStock <= 0 ? 'text-danger' : 'text-warning' }}">
                                            {{ $lowStock <= 0 ? 'Stok habis' : 'Sisa ' . $lowStock . ' unit' }}
                                        </small>
                                    </div>
                                    @if ($lowId)
                                        <a href="{{ route('client.products.edit', $lowId) }}" class="btn btn-sm btn-outline-warning">Restok</a>
                                    @endif
                                </div>
                            @empty
                                <p class="text-muted mb-0">Semua stok produk dalam kondisi aman (&gt; 5 unit).</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>