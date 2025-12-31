<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Peminjaman Barang') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa;
        }
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0099ff 100%);
            color: white;
            padding: 100px 0;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            margin-bottom: 50px;
        }
        .hero-img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .feature-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
        }
        .feature-box:hover {
            transform: translateY(-10px);
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 20px;
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <span class="fw-bold text-primary">Peminjaman Barang Mu</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @if (Route::has('login'))
                    @auth
                        <li class="nav-item">
                            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                               class="btn btn-primary rounded-pill px-4">
                                Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item me-2">
                            <a href="{{ route('login') }}" class="nav-link fw-bold">Login</a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a href="{{ route('register') }}" class="btn btn-outline-primary rounded-pill px-4">
                                    Daftar Akun
                                </a>
                            </li>
                        @endif
                    @endauth
                @endif
            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section text-center text-lg-start mt-5">
    <div class="container">
        <div class="row align-items-center">
            
            <!-- TEXT -->
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">
                    Pinjam Inventaris <br> Lebih Mudah & Cepat
                </h1>
                <p class="lead mb-4 opacity-75">
                    Sistem manajemen peminjaman barang terpadu. Ajukan peminjaman, pantau status,
                    dan berdiskusi dengan admin dalam satu platform.
                </p>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center justify-content-lg-start">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="btn btn-light btn-lg px-4 fw-bold text-primary">
                            Lihat Barang
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="btn btn-light btn-lg px-4 fw-bold text-primary">
                            Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}"
                           class="btn btn-outline-light btn-lg px-4">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>

            <!-- IMAGE (VERSI BARU) -->
            <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                <img src="{{ asset('images/ilustrasi-pinjam.png') }}"
                     alt="Ilustrasi Pinjam Dulu Seratus"
                     class="hero-img">
            </div>

        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="py-5 mb-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kenapa Memilih Sistem Ini?</h2>
            <p class="text-muted">Fitur lengkap untuk kebutuhan inventaris Anda</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box text-center">
                    <div class="feature-icon">🚀</div>
                    <h4 class="fw-bold">Proses Cepat</h4>
                    <p class="text-muted">
                        Ajukan peminjaman barang hanya dengan beberapa klik tanpa ribet.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-box text-center">
                    <div class="feature-icon">🛡️</div>
                    <h4 class="fw-bold">Persetujuan Admin</h4>
                    <p class="text-muted">
                        Verifikasi admin memastikan keamanan dan ketersediaan inventaris.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-box text-center">
                    <div class="feature-icon">💬</div>
                    <h4 class="fw-bold">Fitur Diskusi</h4>
                    <p class="text-muted">
                        Chat langsung dengan admin di setiap pengajuan peminjaman.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-white py-4 border-top">
    <div class="container text-center">
        <p class="mb-0 text-muted">
            &copy; {{ date('Y') }} Sistem Peminjaman Barang - isnainoo_
        </p>
    </div>
</footer>

</body>
</html>
