<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Donasi Online - Berbagi Kebaikan</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #f0f8ff 0%, #e8f4fd 100%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        /* Navbar styling - biru langit cerah */
        .navbar {
            background: linear-gradient(90deg, #1976d2 0%, #42a5f5 100%) !important;
            box-shadow: 0 4px 20px rgba(25, 118, 210, 0.15);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
            letter-spacing: -0.5px;
            transition: transform 0.2s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.02);
            color: white !important;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 4px;
            padding: 8px 16px;
            border-radius: 25px;
            transition: all 0.2s ease;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Active link styling */
        .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.25);
            color: white !important;
        }

        /* Main content area */
        main {
            min-height: calc(100vh - 160px);
        }

        /* Footer styling */
        footer {
            background: white !important;
            border-top: 1px solid #dceefb;
            margin-top: 40px;
        }

        footer p {
            color: #5a6e7c;
            font-size: 0.9rem;
            margin: 0;
        }

        /* Tombol umum - aksen biru */
        .btn-primary {
            background-color: #1976d2;
            border-color: #1976d2;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #0d5ba6;
            border-color: #0d5ba6;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
        }

        .btn-outline-primary {
            color: #1976d2;
            border-color: #1976d2;
        }

        .btn-outline-primary:hover {
            background-color: #1976d2;
            border-color: #1976d2;
        }

        /* Card styling */
        .card {
            border: none;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08) !important;
        }

        /* Badge styling */
        .badge {
            padding: 6px 14px;
            font-weight: 500;
            border-radius: 30px;
        }

        /* Scrollbar custom (optional) */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e0f0ff;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #1976d2;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0d5ba6;
        }
    </style>
</head>

<body>

<!-- Navigasi - Biru Langit Cerah -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-heart-fill me-2" style="color: #ffd966;"></i> DonasiKita
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: none; background: rgba(255,255,255,0.2);">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('create') ? 'active' : '' }}" href="{{ route('create') }}">
                        <i class="bi bi-plus-circle me-1"></i> Donasi Sekarang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('history') ? 'active' : '' }}" href="{{ route('history') }}">
                        <i class="bi bi-clock-history me-1"></i> Riwayat Donasi
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Area Konten Dinamis -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="text-center py-4">
    <div class="container">
        <p>
            <i class="bi bi-shield-check me-1" style="color: #1976d2;"></i> 
            &copy; {{ date('Y') }} Aplikasi Donasi - Berbagi Kebaikan 
            <i class="bi bi-emoji-smile ms-1" style="color: #1976d2;"></i>
        </p>
        <small class="text-muted">Projek PPLG SMK</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>