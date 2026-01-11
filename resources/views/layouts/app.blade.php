<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Penerimaan Peserta Didik Baru')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ===== TEMA PSB ===== */
        .hero-section {
            background: linear-gradient(135deg, #0d6efd, #20c997);
            color: white;
            padding: 120px 0;
            min-height: calc(100vh - 56px);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3.3rem;
            font-weight: 700;
        }

        .hero-section .lead {
            font-size: 1.4rem;
            max-width: 850px;
            margin: 25px auto 40px;
        }

        .hero-section .btn {
            padding: 14px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
        }

        body {
            min-height: 100vh;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/dashboard') }}">
             PSB ONLINE
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">

                <!-- Data Master (TIDAK DIUBAH) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Data Master
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('berkas.index') }}">Berkas</a></li>
                        <li><a class="dropdown-item" href="{{ route('jurusan.index') }}">Jurusan</a></li>
                    </ul>
                </li>

                <!-- Data Akademik (TIDAK DIUBAH) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Data Akademik
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('calon_siswa.index') }}">Calon Siswa</a></li>
                        <li><a class="dropdown-item" href="{{ route('nilai_seleksi.index') }}">Nilai Seleksi</a></li>
                        <li><a class="dropdown-item" href="{{ route('pendaftaran.index') }}">Pendaftaran</a></li>
                    </ul>
                </li>

            </ul>

            <!-- User -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        {{ Auth::user()->name ?? 'Guest' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>

<!-- ===== CONTENT ===== -->
<div class="container-fluid p-0">
    @yield('content')

    <!-- ===== HERO PSB ===== -->
    @if (!trim($__env->yieldContent('content')))
    <section class="hero-section">
        <div class="container">
            <h1 class="animate__animated animate__fadeInDown">
                Penerimaan Peserta Didik Baru
            </h1>

            <p class="lead animate__animated animate__fadeInUp">
                Sistem Informasi Penerimaan Siswa Baru berbasis web  
                untuk mengelola pendaftaran, seleksi nilai, serta
                verifikasi dokumen secara cepat, akurat, dan transparan.
            </p>

            <div class="mt-4 animate__animated animate__fadeInUp animate__delay-1s">
                @auth
                    <a href="{{ route('pendaftaran.index') }}" class="btn btn-light me-3">
                        📝 Pendaftaran
                    </a>
                    <a href="{{ route('berkas.index') }}" class="btn btn-outline-light">
    📂 Berkas Persyaratan
</a>

                @else
                    <a href="{{ route('login') }}" class="btn btn-light me-3">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </section>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@stack('scripts')

</body>
</html>
