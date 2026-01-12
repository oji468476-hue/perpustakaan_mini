<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background: #eee;
        }
    </style>
</head>
<body>

<h3>LAPORAN TRANSAKSI PEMINJAMAN</h3>
<p>Tanggal cetak: {{ now()->format('d-m-Y') }}</p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>User</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Pinjam</th>
            <th>Batas</th>
            <th>Status</th>
            <th>Denda</th>
        </tr>
    </thead>
    <tbody>
    @foreach($borrows as $borrow)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $borrow->user->name }}</td>
            <td>{{ $borrow->book->title }}</td>
            <td>{{ $borrow->book->category }}</td>
            <td>{{ $borrow->borrow_date }}</td>
            <td>{{ $borrow->return_deadline }}</td>
            <td>{{ $borrow->status }}</td>
            <td>
                @if($borrow->fine > 0)
                    Rp {{ number_format($borrow->fine,0,',','.') }}
                @else
                    -
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
