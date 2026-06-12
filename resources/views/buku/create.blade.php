<x-layouts.master title="Tambah Buku">
    <div class="bg-white rounded shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Tambah Buku</h1>
        <form action="{{ route('buku.store') }}" method="POST" class="space-y-4">
            @csrf
            @include('buku.form')
            <div class="flex gap-2">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('buku.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
            </div>
        </form>
    </div>
</x-layouts.master>
