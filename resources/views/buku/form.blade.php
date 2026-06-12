<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block font-semibold mb-1">Kategori</label>
        <select name="category_id" class="w-full border-gray-300 rounded" required>
            <option value="">Pilih Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Judul Buku</label>
        <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" class="w-full border-gray-300 rounded" required>
        @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Jenis Publikasi</label>
        <input type="text" name="publication_type" value="{{ old('publication_type', $book->publication_type ?? '') }}" class="w-full border-gray-300 rounded" placeholder="Contoh: Buku Cetak" required>
        @error('publication_type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Media</label>
        <input type="text" name="media" value="{{ old('media', $book->media ?? '') }}" class="w-full border-gray-300 rounded" placeholder="Contoh: Fisik / Digital" required>
        @error('media') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Pengarang</label>
        <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" class="w-full border-gray-300 rounded" required>
        @error('author') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Penerbit</label>
        <input type="text" name="publisher" value="{{ old('publisher', $book->publisher ?? '') }}" class="w-full border-gray-300 rounded" required>
        @error('publisher') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Tahun</label>
        <input type="number" name="year" value="{{ old('year', $book->year ?? date('Y')) }}" class="w-full border-gray-300 rounded" required>
        @error('year') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Lokasi Rak</label>
        <input type="text" name="rack_location" value="{{ old('rack_location', $book->rack_location ?? '') }}" class="w-full border-gray-300 rounded">
        @error('rack_location') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Edisi</label>
        <input type="text" name="edition" value="{{ old('edition', $book->edition ?? '') }}" class="w-full border-gray-300 rounded">
        @error('edition') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $book->stock ?? 0) }}" class="w-full border-gray-300 rounded" min="0" required>
        @error('stock') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Status</label>
        <select name="status" class="w-full border-gray-300 rounded" required>
            @foreach (['tersedia', 'dipinjam', 'rusak', 'hilang'] as $status)
                <option value="{{ $status }}" @selected(old('status', $book->status ?? 'tersedia') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>
