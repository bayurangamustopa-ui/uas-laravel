<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::query()->with(['category', 'user'])->latest()->paginate(10);

        return view('buku.index', compact('books'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('buku.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBook($request);
        $validated['user_id'] = Auth::id();

        Book::create($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('buku.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validateBook($request);
        $validated['user_id'] = Auth::id();

        $book->update($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validateBook(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'publication_type' => ['required', 'string', 'max:100'],
            'media' => ['required', 'string', 'max:100'],
            'author' => ['required', 'string', 'max:100'],
            'publisher' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'rack_location' => ['nullable', 'string', 'max:50'],
            'edition' => ['nullable', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:tersedia,dipinjam,rusak,hilang'],
        ]);
    }
}
