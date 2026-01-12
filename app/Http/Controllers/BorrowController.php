<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    /**
     * Tampilkan daftar buku (USER)
     */
    public function index()
    {
        $books = Book::where('stock', '>', 0)->get(); // hanya buku tersedia
        $borrows = Auth::user()->borrows()->with('book')->latest()->get();
        return view('borrows.index', compact('books', 'borrows'));
    }

    /**
     * Proses peminjaman buku
     */
    public function store(Book $book)
    {
        $user = Auth::user();

        // ==============================
        // BATAS 3 BUKU AKTIF
        // ==============================
        $activeBorrows = Borrow::where('user_id', $user->id)
            ->where('status', 'BORROWED')
            ->count();

        if ($activeBorrows >= 3) {
            return redirect()->back()
                ->with('error', 'Maksimal 3 buku aktif. Kembalikan buku terlebih dahulu.');
        }

        // ==============================
        // CEK STOK
        // ==============================
        if ($book->stock <= 0) {
            return redirect()->back()
                ->with('error', 'Stok buku habis.');
        }

        // ==============================
        // SIMPAN PEMINJAMAN
        // ==============================
        Borrow::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => now(),
            'return_deadline' => now()->addDays(7),
            'status' => 'BORROWED'
        ]);

        // ==============================
        // KURANGI STOK
        // ==============================
        $book->decrement('stock');

        return redirect()->back()
            ->with('success', 'Buku berhasil dipinjam.');
    }
}
