<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'soccer.id') }} - Booking Lapangan Futsal & Mini Soccer</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html {
            scroll-behavior: smooth;
        }
        .bg-soccer { background-color: #198754 !important; }
        .btn-soccer { background-color: #198754; color: #fff; }
        .btn-soccer:hover { background-color: #146c43; color: #fff; }
        .text-soccer { color: #198754 !important; }
        .hero-section {
            background: linear-gradient(rgba(15, 81, 50, 0.85), rgba(15, 81, 50, 0.85)), url('https://images.unsplash.com/photo-1575361204480-aadea25e6e68?q=80&w=1200') center/cover;
            color: white;
            padding: 100px 0;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-soccer sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ url('/') }}">
                <i class="fa-solid fa-futbol me-2"></i>soccer.id
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link text-white" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#lapangan">Lapangan</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#cara-booking">Cara Booking</a></li>

                    @auth
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle btn btn-outline-light text-white px-3" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge me-2"></i>Dashboard Admin</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('customer.booking.index') }}"><i class="fa-solid fa-list me-2"></i>Booking Saya</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-lg-3"><a class="btn btn-outline-light me-2" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-warning text-dark fw-bold" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <h5 class="fw-bold"><i class="fa-solid fa-futbol text-success me-2"></i>soccer.id</h5>
                    <p class="small text-secondary mb-0">Sistem Reservasi Lapangan Sepak Bola & Mini Soccer Online Terpercaya.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="small mb-2">
                        <a href="mailto:admin@soccer.id" class="text-white text-decoration-none me-3">
                            <i class="fa-solid fa-envelope text-success me-1"></i> admin@soccer.id
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" class="text-white text-decoration-none">
                            <i class="fa-solid fa-phone text-success me-1"></i> +62 812-3456-7890
                        </a>
                    </div>
                    <p class="small text-secondary mb-0">&copy; {{ date('Y') }} soccer.id - Project Akhir RPL SMK. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>