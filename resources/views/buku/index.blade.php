<x-layouts.master title="Master Buku">
    <div class="bg-white rounded shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Master Buku</h1>
            <a href="{{ route('buku.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Buku</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2">No</th>
                        <th class="border p-2">Judul</th>
                        <th class="border p-2">Kategori</th>
                        <th class="border p-2">Penulis</th>
                        <th class="border p-2">Penerbit</th>
                        <th class="border p-2">Tahun</th>
                        <th class="border p-2">Stok</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="border p-2 text-center">{{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}</td>
                            <td class="border p-2">{{ $book->title }}</td>
                            <td class="border p-2">{{ $book->category?->name }}</td>
                            <td class="border p-2">{{ $book->author }}</td>
                            <td class="border p-2">{{ $book->publisher }}</td>
                            <td class="border p-2 text-center">{{ $book->year }}</td>
                            <td class="border p-2 text-center">{{ $book->stock }}</td>
                            <td class="border p-2 text-center">{{ ucfirst($book->status) }}</td>
                            <td class="border p-2 text-center whitespace-nowrap">
                                <a href="{{ route('buku.edit', $book) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                                <form action="{{ route('buku.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="border p-3 text-center">Data buku belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $books->links() }}</div>
    </div>
</x-layouts.master>
