<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h3>📚 Manajemen Buku</h3>

    <a href="{{ route('admin.books.create') }}" class="btn btn-primary mb-3">
        + Tambah Buku
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered bg-white">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
        @foreach($books as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->title }}</td>
            <td>{{ $b->author }}</td>
            <td>{{ $b->year }}</td>
            <td>{{ $b->stock }}</td>
            <td>{{ $b->category }}</td>
            <td>
                <a href="{{ route('admin.books.edit', $b) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.books.destroy', $b) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus buku?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        ← Kembali Dashboard
    </a>
</div>

</body>
</html>
