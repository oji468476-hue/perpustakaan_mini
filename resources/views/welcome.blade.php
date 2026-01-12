<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Mini</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            min-height: 100vh;
        }
        .hero {
            padding: 100px 20px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">📚 Perpustakaan Mini</a>

        <div class="ms-auto">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="btn btn-warning btn-sm me-2">
                        Dashboard Admin
                    </a>
                @endif

                <!-- LOGOUT (WAJIB POST + CSRF) -->
                <a href="{{ route('logout') }}"
                   class="btn btn-danger btn-sm"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>

                <form id="logout-form"
                      action="{{ route('logout') }}"
                      method="POST"
                      class="d-none">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-outline-light btn-sm me-2">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="btn btn-success btn-sm">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="container hero text-center">
    <h1 class="display-5 fw-bold mb-3">Sistem Perpustakaan Mini</h1>

    <p class="lead mb-4">
        Aplikasi sederhana untuk pengelolaan buku dan peminjaman
        berbasis <strong>Laravel</strong>.
    </p>

    @auth
        <a href="/admin/books" class="btn btn-primary btn-lg">
            📚 Manajemen Buku
        </a>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">
            Login
        </a>
        <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg">
            Register
        </a>
    @endauth
</div>

<footer class="text-center text-muted py-3">
    <small>
        © {{ date('Y') }} Perpustakaan Mini — Web Programming
    </small>
</footer>

</body>
</html>
