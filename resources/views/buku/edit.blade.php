<x-layouts.master title="Edit Buku">
    <div class="bg-white rounded shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Edit Buku</h1>
        <form action="{{ route('buku.update', $book) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            @include('buku.form')
            <div class="flex gap-2">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Update</button>
                <a href="{{ route('buku.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
            </div>
        </form>
    </div>
</x-layouts.master>
