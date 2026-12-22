<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - KertasKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/admin/dashboard') }}">KertasKu</a>
            <div class="d-flex align-items-center gap-3 text-white">
                @auth
                    <span>{{ auth()->user()->name }}
                        <span class="badge bg-light text-success ms-1">{{ strtoupper(auth()->user()->role) }}</span>
                    </span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button class="btn btn-outline-light">Logout</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="card border-success shadow-sm">
            <div class="card-body">
                @yield('isi')
            </div>
        </div>
    </main>
</body>
</html>
