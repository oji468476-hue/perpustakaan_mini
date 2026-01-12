<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\BorrowController;
use Barryvdh\DomPDF\Facade\Pdf;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ================= USER =================
    Route::get('/borrows', [BorrowController::class, 'index'])
        ->name('borrows.index');

    Route::post('/borrows/{book}', [BorrowController::class, 'store'])
        ->name('borrows.store');

    // ================= ADMIN =================
    Route::middleware('can:admin')->group(function () {

        Route::get('/admin/borrows/pdf', function () {

    $borrows = \App\Models\Borrow::with(['user','book'])->get();

    $pdf = Pdf::loadView('admin.borrows_pdf', compact('borrows'));

    return $pdf->download('laporan_peminjaman.pdf');

})->name('admin.borrows.pdf');
        Route::get('/admin/borrows/export', function () {

    $filename = 'transaksi_peminjaman.csv';

    $borrows = \App\Models\Borrow::with(['user', 'book'])->get();

    $headers = [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename"
    ];

    $callback = function () use ($borrows) {
        $file = fopen('php://output', 'w');

        fputcsv($file, [
            'User',
            'Judul Buku',
            'Kategori',
            'Pinjam',
            'Batas',
            'Status'
        ]);

        foreach ($borrows as $borrow) {
            fputcsv($file, [
                $borrow->user->name,
                $borrow->book->title,
                $borrow->book->category,
                $borrow->borrow_date,
                $borrow->return_deadline,
                $borrow->status
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);

})->name('admin.borrows.export');


        Route::resource('/admin/books', BookController::class)
            ->names('admin.books');

        Route::get('/admin/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::patch('/admin/borrow/{borrow}/status',
            [DashboardController::class, 'updateStatus']
        )->name('admin.borrow.update');

    });
});
