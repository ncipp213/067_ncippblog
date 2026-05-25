<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ncippblog - @yield('title')</title>
    <!-- Bootstrap 5 + Icons + Font -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fc;
            color: #1e2a3e;
            scroll-behavior: smooth;
        }
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            padding: 16px 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: #0a58ca;
        }
        .nav-link {
            font-weight: 500;
            color: #2c3e50 !important;
            margin: 0 8px;
        }
        .nav-link:hover, .nav-link.active {
            color: #0a58ca !important;
        }
        .btn-primary {
            background-color: #0a58ca;
            border-radius: 30px;
            padding: 8px 24px;
        }
        .card {
            border: none;
            border-radius: 20px;
            transition: 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        footer {
            background-color: #0a2540;
            color: #cbd5e1;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        footer a {
            color: #cbd5e1;
            text-decoration: none;
        }
        footer a:hover { color: white; }
        .hero-section {
            background: linear-gradient(135deg, #0a2540 0%, #1e4a76 100%);
            color: white;
            padding: 100px 0;
        }
        .section-title {
            font-weight: 700;
            margin-bottom: 2rem;
            border-left: 5px solid #0a58ca;
            padding-left: 20px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">ncippblog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/profile') }}">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Articles</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>

                    {{-- Menu Admin Pesan (hanya tampil jika sudah login) --}}
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('contacts.index') }}">Admin Pesan</a></li>
                    @endauth

                    {{-- Menu Autentikasi --}}
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main style="margin-top: 76px;">
        @yield('content')
    </main>

    <footer>
        <div class="container text-center">
            <p>&copy; {{ date('Y') }} ncippblog - Personal Blog of Information Technology Student</p>
            <div class="mt-2">
                <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                <a href="#" class="me-3"><i class="bi bi-linkedin"></i></a>
                <a href="#" class="me-3"><i class="bi bi-github"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>