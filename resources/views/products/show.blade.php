<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Produk</h2>
    </x-slot>

    @include('partials.styles')

    <div class="kt-wrap kt-narrow" style="max-width:56rem;">
        <div class="kt-card" style="padding:0; overflow:hidden;">
            <div class="kt-detail-head">
                <h3>{{ $product->name }}</h3>
                <p>Informasi lengkap produk</p>
            </div>

            <div class="kt-detail">
                <div>
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="kt-img-big">
                    @else
                        <div class="kt-img-empty">Tidak ada gambar</div>
                    @endif
                    <p class="kt-muted kt-center" style="margin-top:8px;">Foto Produk</p>
                </div>

                <div>
                    <h4 style="font-weight:600; margin:0 0 16px;">Informasi Produk</h4>

                    <div class="kt-muted">Nama Produk</div>
                    <p style="margin:2px 0 16px;">{{ $product->name }}</p>

                    <div class="kt-muted">Harga Produk</div>
                    <div class="kt-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                    <div class="kt-muted">Stok Produk</div>
                    <p style="margin:4px 0 16px;">
                        @if ($product->stock > 0)
                            <span class="kt-badge kt-badge-green">{{ $product->stock }} Tersedia</span>
                        @else
                            <span class="kt-badge kt-badge-red">Habis</span>
                        @endif
                    </p>

                    <div class="kt-muted">Deskripsi Produk</div>
                    <p style="margin:2px 0 24px;">{{ $product->description ?: '-' }}</p>

                    <div class="kt-actions">
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('products.edit', $product) }}" class="kt-btn kt-amber">Edit Produk</a>
                        @endif
                        <a href="{{ route('products.index') }}" class="kt-btn kt-gray">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
