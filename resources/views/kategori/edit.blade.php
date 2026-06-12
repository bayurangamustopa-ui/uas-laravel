<x-layouts.master title="Edit Kategori">
    <div class="bg-white rounded shadow p-6 max-w-2xl">
        <h1 class="text-2xl font-bold mb-4">Edit Kategori</h1>
        <form action="{{ route('kategori.update', $category) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            @include('kategori.form')
            <div class="flex gap-2">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Update</button>
                <a href="{{ route('kategori.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
            </div>
        </form>
    </div>
</x-layouts.master>
