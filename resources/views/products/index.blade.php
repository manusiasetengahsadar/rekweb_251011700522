<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Produk</h2>
    </x-slot>

    @include('partials.styles')

    @php
        $isAdmin = optional(auth()->user())->isAdmin() ?? false;
        $storageLinkReady = file_exists(public_path('storage'));
    @endphp

    <div class="kt-wrap">
        @if (! $storageLinkReady)
            <div class="alert alert-danger" style="margin-bottom:12px;">
                Symlink <code>public/storage</code> belum ditemukan. Jalankan <code>php artisan storage:link</code> di terminal agar gambar produk tampil.
            </div>
        @endif

        @if (session('success'))
            <div class="kt-alert">{{ session('success') }}</div>
        @endif
        @if (!empty($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="kt-card">
            <div class="kt-row" style="gap:12px; flex-wrap:wrap;">
                <h3 class="kt-title">Data Produk (REST API)</h3>

                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <form method="GET" action="{{ route('client.products.index') }}" style="display:flex; gap:6px; margin:0;">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama produk..."
                            style="padding:6px 10px; border:1px solid #cbd5e1; border-radius:6px;"
                        >
                        <button type="submit" class="kt-btn kt-btn-sm kt-blue">Cari</button>
                        @if (request()->filled('search'))
                            <a href="{{ route('client.products.index') }}" class="kt-btn kt-btn-sm">Reset</a>
                        @endif
                    </form>

                    @if ($isAdmin)
                        <a href="{{ route('client.products.create') }}" class="kt-btn kt-blue">+ Tambah Produk</a>
                    @endif
                </div>
            </div>

            <div class="kt-table-wrap">
                <table class="kt-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar Produk</th>
                            <th>Nama Produk</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="kt-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            @php
                                $id          = $product['id'] ?? null;
                                $name        = $product['name'] ?? ($product['nama'] ?? '-');
                                $description = $product['description'] ?? ($product['deskripsi'] ?? '-');
                                $price       = (float) ($product['price'] ?? ($product['harga'] ?? 0));
                                $stock       = (int) ($product['stock'] ?? ($product['stok'] ?? 0));
                                $rawImage    = $product['image'] ?? ($product['gambar'] ?? null);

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
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $name }}" class="kt-thumb">
                                    @else
                                        <div class="kt-thumb-empty">N/A</div>
                                    @endif
                                </td>
                                <td><strong>{{ $name }}</strong></td>
                                <td>{{ $description ?: '-' }}</td>
                                <td>Rp {{ number_format($price, 0, ',', '.') }}</td>
                                <td>{{ $stock }}</td>
                                <td>
                                    <div class="kt-actions" style="justify-content:center;">
                                        @if ($id)
                                            {{-- Detail: semua user --}}
                                            <a href="{{ route('client.products.show', $id) }}" class="kt-btn kt-btn-sm kt-blue">Detail</a>

                                            {{-- Edit & Hapus: hanya admin --}}
                                            @if ($isAdmin)
                                                <a href="{{ route('client.products.edit', $id) }}" class="kt-btn kt-btn-sm kt-amber">Edit</a>

                                                <form action="{{ route('client.products.destroy', $id) }}" method="POST"
                                                      onsubmit="return confirm('Yakin hapus produk ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="kt-btn kt-btn-sm kt-red">Hapus</button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="kt-muted">-</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="kt-center kt-muted" style="padding:24px;">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="kt-muted" style="margin:16px 0 0;">Menampilkan daftar data produk yang tersedia.</p>
        </div>
    </div>
</x-app-layout>