<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Film & Anime Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="d-flex">
        <!-- Sidebar Admin -->
        <div class="bg-dark text-white p-3 min-vh-100" style="width: 250px;">
            <h5 class="mb-3 border-bottom pb-2"><i class="bi bi-film"></i> Admin Film & Anime</h5>
            <div class="mb-3 small text-secondary">
                Login sebagai:<br>
                <strong class="text-white">{{ Auth::user()->name }}</strong><br>
                <span>{{ Auth::user()->email }}</span>
            </div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'bg-primary rounded' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kategori.index') }}" class="nav-link text-white {{ request()->routeIs('admin.kategori.*') ? 'bg-primary rounded' : '' }}">
                        <i class="bi bi-tags me-2"></i> Data Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.produk.index') }}" class="nav-link text-white {{ request()->routeIs('admin.produk.*') ? 'bg-primary rounded' : '' }}">
                        <i class="bi bi-collection-play me-2"></i> Data Produk / Film
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.penjualan.index') }}" class="nav-link text-white {{ request()->routeIs('admin.penjualan.*') ? 'bg-primary rounded' : '' }}">
                        <i class="bi bi-receipt me-2"></i> Daftar Penjualan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.pengguna.index') }}" class="nav-link text-white {{ request()->routeIs('admin.pengguna.*') ? 'bg-primary rounded' : '' }}">
                        <i class="bi bi-people me-2"></i> Data Pengguna
                    </a>
                </li>
                <hr class="text-secondary">
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}" class="nav-link text-white">
                        <i class="bi bi-person-gear me-2"></i> Profil Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link text-info">
                        <i class="bi bi-globe me-2"></i> Lihat Website
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Konten Utama -->
        <div class="flex-grow-1 p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>