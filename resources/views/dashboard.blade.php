<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Perpustakaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-2">Selamat Datang di Aplikasi Perpustakaan</h3>
                    <p class="mb-4">Silakan kelola data master kategori dan buku melalui menu di bawah ini.</p>
                    <div class="flex gap-3">
                        <a href="{{ route('kategori.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Master Kategori</a>
                        <a href="{{ route('buku.index') }}" class="px-4 py-2 bg-green-600 text-white rounded">Master Buku</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
