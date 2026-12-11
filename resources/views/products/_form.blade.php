<div class="kt-field">
    <label for="name">Nama Produk</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}">
    @error('name') <p class="kt-error">{{ $message }}</p> @enderror
</div>

<div class="kt-field">
    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="kt-error">{{ $message }}</p> @enderror
</div>

<div class="kt-field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <p class="kt-error">{{ $message }}</p> @enderror
</div>

<div class="kt-field">
    <label for="price">Harga (Rp)</label>
    <input type="number" id="price" name="price" min="0" step="any" value="{{ old('price', isset($product) ? (int) $product->price : '') }}">
    @error('price') <p class="kt-error">{{ $message }}</p> @enderror
</div>

<div class="kt-field">
    <label for="stock">Stok</label>
    <input type="number" id="stock" name="stock" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}">
    @error('stock') <p class="kt-error">{{ $message }}</p> @enderror
</div>

<div class="kt-field">
    <label for="image">Gambar Produk</label>
    @if (!empty($product?->image))
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="kt-thumb" style="width:96px;height:96px;margin-bottom:8px;">
        <p class="kt-muted" style="margin:0 0 8px;">Kosongkan jika tidak ingin mengganti gambar.</p>
    @endif
    <input type="file" id="image" name="image" accept="image/*">
    @error('image') <p class="kt-error">{{ $message }}</p> @enderror
</div>