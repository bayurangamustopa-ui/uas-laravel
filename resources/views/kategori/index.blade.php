<x-layouts.master title="Master Kategori">
    <div class="bg-white rounded shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Master Kategori</h1>
            <a href="{{ route('kategori.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Kategori</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2 w-16">No</th>
                        <th class="border p-2">Nama Kategori</th>
                        <th class="border p-2">Deskripsi</th>
                        <th class="border p-2 w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="border p-2 text-center">{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                            <td class="border p-2">{{ $category->name }}</td>
                            <td class="border p-2">{{ $category->description ?? '-' }}</td>
                            <td class="border p-2 text-center">
                                <a href="{{ route('kategori.edit', $category) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                                <form action="{{ route('kategori.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border p-3 text-center">Data kategori belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $categories->links() }}</div>
    </div>
</x-layouts.master>
