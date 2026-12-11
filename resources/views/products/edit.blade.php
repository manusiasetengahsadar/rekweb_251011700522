<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Produk</h2>
    </x-slot>

    @include('partials.styles')

    <div class="kt-wrap kt-narrow">
        <div class="kt-card">
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('products._form')

                <div class="kt-actions">
                    <button type="submit" class="kt-btn kt-amber">Perbarui</button>
                    <a href="{{ route('products.index') }}" class="kt-btn kt-gray">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
