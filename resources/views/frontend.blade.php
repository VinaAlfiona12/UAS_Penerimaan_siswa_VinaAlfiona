<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Siswa Baru - SMK Jaya</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        :root {
            --primary-color: #1E3A8A;   /* Biru Pendidikan */
            --accent-color: #3B82F6;    /* Biru Cerah */
            --light-bg: #F1F5F9;
            --dark-text: #1F2933;
            --light-text: #FFFFFF;
            --danger-color: #DC2626;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            padding: 0;
            color: var(--dark-text);
        }

        /* Header */
        .main-header {
            background-color: var(--light-text);
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            padding: 15px 0;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: auto;
            padding: 0 20px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            margin-left: 20px;
            position: relative;
        }

        .nav-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: var(--accent-color);
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 6px;
            top: 100%;
            left: 0;
            min-width: 160px;
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 15px;
            color: var(--dark-text);
        }

        .dropdown-menu a:hover {
            background: var(--light-bg);
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(rgba(30,58,138,.75), rgba(30,58,138,.75)),
                        url("{{ asset('img/sekolah.jpg') }}") center/cover no-repeat;
            color: #fff;
            text-align: center;
            padding: 120px 20px;
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        .hero-section p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: auto;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--accent-color);
            color: #fff;
        }

        .btn-secondary {
            background: #1E40AF;
            color: #fff;
        }

        .btn-primary:hover,
        .btn-secondary:hover {
            opacity: 0.9;
        }

        /* Services */
        .services-overview {
            padding: 80px 20px;
            text-align: center;
        }

        .service-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .service-card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        .service-card .icon {
            font-size: 3em;
            color: var(--accent-color);
            margin-bottom: 10px;
        }

        /* Why Choose Us */
        .why-choose-us {
            padding: 80px 20px;
            background: #fff;
            text-align: center;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .feature-item {
            background: var(--light-bg);
            padding: 25px;
            border-radius: 10px;
        }

        .feature-item i {
            font-size: 2.5em;
            color: var(--accent-color);
            margin-bottom: 10px;
        }

        /* Footer */
        .main-footer {
            background: var(--primary-color);
            color: #fff;
            padding: 30px 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<header class="main-header">
    <nav class="navbar">
        <h2 style="color: var(--primary-color)">SMK JAYA</h2>

        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li><a href="{{ url('/jurusan') }}">Jurusan</a></li>
            <li><a href="{{ url('/pendaftaran') }}">Pendaftaran</a></li>
            <li><a href="{{ url('/pengumuman') }}">Pengumuman</a></li>

            {{-- Autentikasi Laravel (TIDAK DIUBAH) --}}
            @guest
                <li><a href="{{ route('login') }}">Login</a></li>
                @if(Route::has('register'))
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endif
            @else
                <li class="dropdown">
                    <a href="#">{{ Auth::user()->name }} <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="{{ url('/dashboard') }}">Dashboard</a>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                           Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </div>
                </li>
            @endguest
        </ul>
    </nav>
</header>

<main>
    <section class="hero-section">
        <h1>PENERIMAAN SISWA BARU</h1>
        <p>Selamat datang di Sistem Informasi Penerimaan Siswa Baru SMK Jaya. Daftar sekarang dan wujudkan masa depanmu.</p>
        <br>
        <a href="{{ url('/pendaftaran') }}" class="btn btn-primary">Daftar Sekarang</a>
        <a href="{{ url('/jurusan') }}" class="btn btn-secondary">Lihat Jurusan</a>
    </section>

    <section class="services-overview">
        <h2>Alur Pendaftaran</h2>
        <div class="service-cards">
            <div class="service-card">
                <i class="fas fa-user-edit icon"></i>
                <h3>Isi Formulir</h3>
                <p>Calon siswa mengisi data pendaftaran secara online.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-upload icon"></i>
                <h3>Upload Berkas</h3>
                <p>Unggah dokumen persyaratan dengan mudah.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-check-circle icon"></i>
                <h3>Seleksi & Pengumuman</h3>
                <p>Hasil seleksi diumumkan melalui sistem.</p>
            </div>
        </div>
    </section>

    <section class="why-choose-us">
        <h2>Mengapa Memilih SMK Jaya?</h2>
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-school"></i>
                <h3>Fasilitas Lengkap</h3>
                <p>Lingkungan belajar yang nyaman dan modern.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Guru Profesional</h3>
                <p>Dibimbing oleh tenaga pendidik berpengalaman.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-graduation-cap"></i>
                <h3>Lulusan Berkualitas</h3>
                <p>Siap kerja dan siap melanjutkan pendidikan.</p>
            </div>
        </div>
    </section>
</main>

<footer class="main-footer">
    <p>&copy; {{ date('Y') }} SMK Jaya - Penerimaan Siswa Baru</p>
</footer>

</body>
</html>
