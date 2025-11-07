<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'University Event Hub') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.4rem;
            color: #000000 !important;
        }

        .nav-link {
            font-weight: 500;
            color: #495057 !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.2rem;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background-color: #f8f9fa;
            color: #000000 !important;
        }

        .nav-link.active {
            background-color: #000000;
            color: #ffffff !important;
        }

        .login-btn {
            background-color: #000000;
            color: #ffffff;
            border: 1px solid #000000;
            padding: 0.5rem 1.5rem;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .login-btn:hover {
            background-color: #333333;
            border-color: #333333;
            color: #ffffff;
        }

        .logout-btn {
            background-color: transparent;
            border: 1px solid #dc3545;
            color: #dc3545;
            padding: 0.5rem 1.5rem;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background-color: #dc3545;
            color: #ffffff;
        }

        .admin-menu {
            border-left: 2px solid #e9ecef;
            padding-left: 1rem;
            margin-left: 1rem;
        }

        .dropdown-menu {
            border: 1px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
        }

        .dropdown-item {
            padding: 0.6rem 1.2rem;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #000000;
        }

        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .hero-section {
            background: linear-gradient(135deg, #000000 0%, #333333 100%);
            color: white;
            padding: 100px 0;
        }

        .event-card {
            transition: transform 0.2s ease;
            border: 1px solid #e9ecef;
        }

        .event-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .organization-badge {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
            color: #6c757d;
        }
    </style>
</head>
<body class="font-sans antialiased" style="font-family: 'Inter', sans-serif;">
    <!-- Clean Professional Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-calendar-event me-2"></i>
                University Event Hub
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Main Navigation -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register-event.create') ? 'active' : '' }}" href="{{ route('register-event.create') }}">
                            Register
                        </a>
                    </li>
                </ul>

                <!-- Right Side - Authentication -->
                <div class="navbar-nav ms-auto align-items-center">
                    @auth
                        <!-- Admin Section -->
                        <div class="nav-item dropdown admin-menu">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i>
                                Admin
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.events.index') }}">
                                        <i class="bi bi-calendar me-2"></i>Manage Events
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.registrations.index') }}">
                                        <i class="bi bi-list-check me-2"></i>View Registrations
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="nav-item ms-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="logout-btn btn">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Guest Login -->
                        <div class="nav-item">
                            <a class="login-btn btn" href="{{ route('login') }}">
                                Admin Login
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <footer class="bg-dark text-white mt-5 py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-calendar-event text-warning me-2"></i>
                        University Event Hub
                    </h5>
                    <p class="text-light mb-4">
                        Your central platform for discovering and registering for events across Makerere University
                        and partner organizations. From workshops and seminars to conferences and social gatherings.
                    </p>
                    <div class="d-flex">
                        <a href="#" class="text-warning me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-warning me-3"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-warning me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-warning"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-warning">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-light text-decoration-none">About Us</a></li>
                        <li><a href="{{ route('register-event.create') }}" class="text-light text-decoration-none">Event Registration</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-warning">Contact</h6>
                    <ul class="list-unstyled text-light">
                        <li><i class="bi bi-geo-alt me-2"></i>Makerere University</li>
                        <li><i class="bi bi-envelope me-2"></i>events@makerere.ac.ug</li>
                        <li><i class="bi bi-telephone me-2"></i>+256 XXX XXX XXX</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-warning">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 University Event Hub - Connecting Students with Opportunities</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
