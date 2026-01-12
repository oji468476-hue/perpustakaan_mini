<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    public function index()
    {
        Gate::authorize('admin');

        $books = Book::latest()->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        Gate::authorize('admin');

        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin');

        $request->validate([
            'title' => 'required|min:3',
            'author' => 'required',
            'year' => 'required|digits:4',
            'stock' => 'required|integer|min:0',
            'category' => 'required',
        ]);

        Book::create($request->all());

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        Gate::authorize('admin');

        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        Gate::authorize('admin');

        $request->validate([
            'title' => 'required|min:3',
            'author' => 'required',
            'year' => 'required|digits:4',
            'stock' => 'required|integer|min:0',
            'category' => 'required',
        ]);

        $book->update($request->all());

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        Gate::authorize('admin');

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}
