<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Admin Dashboard - Perpustakaan Mini</span>
        <a href="/" class="btn btn-sm btn-outline-light">Home</a>
    </div>
</nav>

<div class="container mt-4">
<a href="{{ route('admin.borrows.pdf') }}"
   class="btn btn-danger btn-sm mb-3">
   🧾 Export PDF
</a>

    <!-- EXPORT CSV -->
    <a href="{{ route('admin.borrows.export') }}"
       class="btn btn-success btn-sm mb-3">
        ⬇ Export CSV
    </a>

    <h4 class="mb-3">📚 Data Transaksi Peminjaman</h4>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- FILTER -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">-- Status --</option>
                <option value="BORROWED" {{ request('status')=='BORROWED' ? 'selected' : '' }}>BORROWED</option>
                <option value="RETURNED" {{ request('status')=='RETURNED' ? 'selected' : '' }}>RETURNED</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">-- Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category')==$cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Judul buku" value="{{ request('keyword') }}">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <!-- TABLE -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered table-striped m-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Pinjam</th>
                        <th>Batas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($borrows as $borrow)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $borrow->user->name }}</td>
                        <td>{{ $borrow->book->title }}</td>
                        <td>{{ $borrow->book->category }}</td>
                        <td>{{ $borrow->borrow_date }}</td>
                        <td>{{ $borrow->return_deadline }}</td>
                        <td>
                            <span class="badge bg-{{ $borrow->status === 'BORROWED' ? 'warning' : 'success' }}">
                                {{ $borrow->status }}
                            </span>
                        </td>
                        <td>
                            @if($borrow->status === 'BORROWED')
                                <form method="POST" action="{{ route('admin.borrow.update', $borrow->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="RETURNED">
                                    <button class="btn btn-sm btn-success">
                                        Tandai Returned
                                    </button>
                                </form>
                            @else
                                -
                            @endif
                        </td>

                        <!-- DENDA (SUDAH BENAR) -->
                        <td>
                            @php
                                $denda = 0;
                                if ($borrow->status === 'BORROWED' && now()->gt($borrow->return_deadline)) {
                                    $daysLate = now()->diffInDays($borrow->return_deadline);
                                    $denda = $daysLate * 2000;
                                }
                            @endphp

                            @if($denda > 0)
                                <span class="text-danger fw-bold">
                                    Rp {{ number_format($denda, 0, ',', '.') }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
