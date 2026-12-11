<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    @include('partials.styles')

    <div class="kt-wrap">
        <div class="kt-hero">
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p>
                Login sebagai <strong>{{ Auth::user()->isAdmin() ? 'Admin' : 'Tamu' }}</strong>
                &middot; Sistem Informasi Katalog Inventaris
            </p>
        </div>

        <div class="kt-grid4">
            <div class="kt-stat">
                <div class="kt-stat-label">Total Produk</div>
                <div class="kt-stat-value">{{ $stats['products'] }}</div>
            </div>
            <div class="kt-stat" style="border-left-color:#16a34a;">
                <div class="kt-stat-label">Total Stok Barang</div>
                <div class="kt-stat-value">{{ number_format($stats['stock'], 0, ',', '.') }}</div>
            </div>
            <div class="kt-stat" style="border-left-color:#dc2626;">
                <div class="kt-stat-label">Stok Menipis (&le; 2)</div>
                <div class="kt-stat-value">{{ $stats['low_stock'] }}</div>
            </div>
            <div class="kt-stat" style="border-left-color:#7c3aed;">
                <div class="kt-stat-label">Total Mahasiswa</div>
                <div class="kt-stat-value">{{ $stats['mahasiswa'] }}</div>
            </div>
        </div>

        <div class="kt-grid2">
            <div class="kt-card">
                <div class="kt-row" style="margin-bottom:12px;">
                    <h3 class="kt-title">Produk Terbaru</h3>
                    <a href="{{ route('products.index') }}" class="kt-btn kt-btn-sm kt-blue">Lihat Semua</a>
                </div>
                <div class="kt-table-wrap">
                    <table class="kt-table">
                        <thead>
                            <tr><th>Nama</th><th>Harga</th><th>Stok</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($latestProducts as $p)
                                <tr>
                                    <td><a href="{{ route('products.show', $p) }}" style="color:#2563eb;">{{ $p->name }}</a></td>
                                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="kt-badge {{ $p->stock > 2 ? 'kt-badge-green' : ($p->stock > 0 ? 'kt-badge-amber' : 'kt-badge-red') }}">
                                            {{ $p->stock > 0 ? $p->stock : 'Habis' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="kt-center kt-muted">Belum ada produk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kt-card">
                <div class="kt-row" style="margin-bottom:12px;">
                    <h3 class="kt-title">Mahasiswa Terbaru</h3>
                    <a href="{{ route('mahasiswa.index') }}" class="kt-btn kt-btn-sm kt-blue">Lihat Semua</a>
                </div>
                <div class="kt-table-wrap">
                    <table class="kt-table">
                        <thead>
                            <tr><th>NIM</th><th>Nama</th><th>Jurusan</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($latestMahasiswa as $m)
                                <tr>
                                    <td>{{ $m->nim }}</td>
                                    <td>{{ $m->nama }}</td>
                                    <td>{{ $m->jurusan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="kt-center kt-muted">Belum ada data mahasiswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
