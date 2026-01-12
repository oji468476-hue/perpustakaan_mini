<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrow;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =====================
        // AUTHORIZATION (ADMIN)
        // =====================
        if (!Gate::allows('admin')) {
            abort(403);
        }

        // =====================
        // FILTER
        // =====================
        $status = $request->status;
        $category = $request->category;
        $keyword = $request->keyword;

        $borrows = Borrow::with(['user', 'book'])
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($category, function ($q) use ($category) {
                $q->whereHas('book', function ($b) use ($category) {
                    $b->where('category', $category);
                });
            })
            ->when($keyword, function ($q) use ($keyword) {
                $q->whereHas('book', function ($b) use ($keyword) {
                    $b->where('title', 'like', "%$keyword%");
                });
            })
            ->latest()
            ->get();

        $categories = Book::select('category')->distinct()->pluck('category');

        return view('admin.dashboard', compact('borrows', 'categories'));
    }

   public function updateStatus(Request $request, Borrow $borrow)
{
    if (!Gate::allows('admin')) {
        abort(403);
    }

    $request->validate([
        'status' => 'required|in:BORROWED,RETURNED'
    ]);

    if ($borrow->status === 'BORROWED' && $request->status === 'RETURNED') {

        $fine = 0;

        if (now()->gt($borrow->return_deadline)) {
            $daysLate = now()->diffInDays($borrow->return_deadline);
            $fine = $daysLate * 2000;
        }

        // tambah stok
        $borrow->book->increment('stock');

        // update borrow
        $borrow->update([
            'status' => 'RETURNED',
            'return_date' => now(),
            'fine' => $fine
        ]);
    }

    return redirect()->back();
}

}
