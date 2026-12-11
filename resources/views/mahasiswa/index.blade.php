<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Mahasiswa</h2>
    </x-slot>

    @include('partials.styles')

    @php($isAdmin = auth()->user()->isAdmin())

    <div class="kt-wrap">
        @if (session('success'))
            <div class="kt-alert">{{ session('success') }}</div>
        @endif

        <div class="kt-card">
            <div class="kt-row">
                <h3 class="kt-title">Data Mahasiswa</h3>

                @if ($isAdmin)
                    <a href="{{ route('mahasiswa.create') }}" class="kt-btn kt-blue">+ Tambah Mahasiswa</a>
                @endif
            </div>

            <div class="kt-table-wrap">
                <table class="kt-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            @if ($isAdmin)
                                <th class="kt-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswas as $m)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $m->nim }}</td>
                                <td>{{ $m->nama }}</td>
                                <td>{{ $m->jurusan }}</td>
                                @if ($isAdmin)
                                    <td>
                                        <div class="kt-actions" style="justify-content:center;">
                                            <a href="{{ route('mahasiswa.edit', $m) }}" class="kt-btn kt-btn-sm kt-amber">Edit</a>

                                            <form action="{{ route('mahasiswa.destroy', $m) }}" method="POST"
                                                  onsubmit="return confirm('Yakin hapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="kt-btn kt-btn-sm kt-red">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 5 : 4 }}" class="kt-center kt-muted" style="padding:24px;">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
