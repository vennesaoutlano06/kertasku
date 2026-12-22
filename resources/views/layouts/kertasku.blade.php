<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KertasKu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('setoran.index') }}">KertasKu</a>
            <div class="d-flex align-items-center gap-3">
                <a class="text-white text-decoration-none" href="{{ route('setoran.index') }}">Setoran</a>
                @if (auth()->user()?->role === 'admin')
                 <a class="text-white text-decoration-none" href="{{ route('admin.setoran.index') }}">Verifikasi</a>
                @endif
                <span class="navbar-text text-white-50">{{ auth()->user()->name ?? '' }}</span>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
