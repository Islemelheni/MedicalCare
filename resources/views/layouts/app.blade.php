<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MedicalCare')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f8fb;
            font-family: Arial, Helvetica, sans-serif;
            color: #102a43;
        }

        .medical-navbar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .medical-brand {
            font-size: 26px;
            font-weight: 900;
            color: #0d6efd;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .medical-brand span {
            color: #00bcd4;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0d6efd, #00bcd4);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 10px 22px rgba(13, 110, 253, 0.25);
        }

        .medical-nav-link {
            color: #334155 !important;
            font-weight: 700;
            border-radius: 30px;
            padding: 10px 15px !important;
            margin: 0 3px;
            transition: 0.2s;
        }

        .medical-nav-link:hover {
            background: #e7f3ff;
            color: #0d6efd !important;
        }

        .medical-nav-link.active {
            background: #0d6efd;
            color: white !important;
        }

        .user-pill {
            background: #f1f7ff;
            border: 1px solid #d8e8ff;
            border-radius: 30px;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #102a43;
            font-weight: 700;
        }

        .user-pill i {
            color: #0d6efd;
        }

        .role-badge {
            background: #e7f3ff;
            color: #0d6efd;
            border-radius: 30px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .btn-logout {
            border: none;
            background: #fff1f1;
            color: #dc3545;
            border-radius: 30px;
            padding: 9px 16px;
            font-weight: 800;
            transition: 0.2s;
        }

        .btn-logout:hover {
            background: #dc3545;
            color: white;
        }

        .navbar-toggler {
            border: none;
            box-shadow: none !important;
        }

        main {
            padding-top: 28px;
            padding-bottom: 20px;
            min-height: 70vh;
        }

        .medical-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .stat-card {
            border-radius: 18px;
            color: white;
            padding: 25px;
        }

        .bg-blue {
            background: linear-gradient(135deg, #0d6efd, #4dabf7);
        }

        .bg-green {
            background: linear-gradient(135deg, #198754, #51cf66);
        }

        .bg-orange {
            background: linear-gradient(135deg, #fd7e14, #ffc078);
        }

        .btn-medical {
            border-radius: 25px;
            padding: 10px 22px;
            font-weight: 700;
        }

        .doctor-img {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
            background: #e9ecef;
        }

        /* FOOTER */
        .medical-footer {
            margin-top: 55px;
        }

        .footer-card {
            background:
                radial-gradient(circle at top left, rgba(0,188,212,0.28), transparent 35%),
                linear-gradient(135deg, #102a43, #0d6efd);
            color: white;
            border-radius: 34px 34px 0 0;
            padding: 44px 36px 22px;
            box-shadow: 0 -12px 35px rgba(15, 23, 42, 0.12);
            overflow: hidden;
        }

        .footer-logo {
            width: 56px;
            height: 56px;
            border-radius: 20px;
            background: rgba(255,255,255,0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 12px 26px rgba(0,0,0,0.15);
        }

        .footer-card h4 span {
            color: #8ee8ff;
        }

        .footer-text {
            color: rgba(255,255,255,0.82);
            line-height: 1.7;
        }

        .footer-title {
            font-weight: 900;
            margin-bottom: 16px;
            color: white;
        }

        .footer-link {
            display: block;
            color: rgba(255,255,255,0.82);
            text-decoration: none;
            margin-bottom: 9px;
            font-weight: 600;
            transition: 0.2s;
        }

        .footer-link:hover {
            color: white;
            transform: translateX(4px);
        }

        .footer-contact {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.84);
            margin-bottom: 10px;
        }

        .footer-contact i {
            color: #8ee8ff;
        }

        .footer-user {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.14);
            border-radius: 18px;
            padding: 12px;
        }

        .footer-user i {
            font-size: 30px;
            color: #8ee8ff;
        }

        .footer-user small {
            display: block;
            color: rgba(255,255,255,0.78);
            text-transform: capitalize;
        }

        .footer-line {
            border-color: rgba(255,255,255,0.18);
            margin: 26px 0 16px;
        }

        .footer-bottom {
            color: rgba(255,255,255,0.8);
        }

        @media(max-width: 991px) {
            .navbar-nav {
                margin-top: 18px;
                gap: 8px;
            }

            .user-actions {
                margin-top: 15px;
                flex-direction: column;
                align-items: flex-start !important;
            }

            .medical-nav-link {
                margin: 2px 0;
            }

            .footer-card {
                padding: 34px 24px 20px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg medical-navbar">
    <div class="container-fluid px-4">

        {{-- BRAND --}}
        @auth
            @if(auth()->user()->role === 'admin')
                <a class="medical-brand" href="{{ route('admin.dashboard') }}">
            @elseif(auth()->user()->role === 'medecin')
                <a class="medical-brand" href="{{ route('medecin.dashboard') }}">
            @else
                <a class="medical-brand" href="{{ route('patient.dashboard') }}">
            @endif
        @else
            <a class="medical-brand" href="{{ url('/') }}">
        @endauth
                <div class="brand-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                Medical<span>Care</span>
            </a>

        {{-- MOBILE BUTTON --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#medicalNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="medicalNavbar">

            {{-- LINKS --}}
            <ul class="navbar-nav mx-auto">

                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                               href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('admin.medecins.*') ? 'active' : '' }}"
                               href="{{ route('admin.medecins.index') }}">
                                <i class="bi bi-person-badge"></i> Médecins
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                               href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people"></i> Utilisateurs
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('admin.rendezvous.*') ? 'active' : '' }}"
                               href="{{ route('admin.rendezvous.index') }}">
                                <i class="bi bi-calendar-check"></i> Rendez-vous
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'patient')
                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}"
                               href="{{ route('patient.dashboard') }}">
                                <i class="bi bi-house-heart"></i> Accueil
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('patient.medecins.*') ? 'active' : '' }}"
                               href="{{ route('patient.medecins.index') }}">
                                <i class="bi bi-search"></i> Médecins
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('patient.rendezvous.*') ? 'active' : '' }}"
                               href="{{ route('patient.rendezvous.index') }}">
                                <i class="bi bi-calendar-heart"></i> Mes rendez-vous
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'medecin')
                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('medecin.dashboard') ? 'active' : '' }}"
                               href="{{ route('medecin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link medical-nav-link {{ request()->routeIs('medecin.rendezvous.*') ? 'active' : '' }}"
                               href="{{ route('medecin.rendezvous.index') }}">
                                <i class="bi bi-calendar2-week"></i> Planning
                            </a>
                        </li>
                    @endif
                @else
                    <li class="nav-item">
                        <a class="nav-link medical-nav-link" href="{{ url('/') }}">
                            Accueil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link medical-nav-link" href="{{ route('public.medecins.index') }}">
                            Médecins
                        </a>
                    </li>
                @endauth

            </ul>

            {{-- USER ACTIONS --}}
            <div class="d-flex align-items-center gap-2 user-actions">

                @auth
                    <div class="user-pill">
                        <i class="bi bi-person-circle"></i>
                        {{ auth()->user()->name }}
                    </div>

                    <div class="role-badge">
                        {{ auth()->user()->role }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right"></i>
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill fw-bold px-4">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary rounded-pill fw-bold px-4">
                        Créer un compte
                    </a>
                @endauth

            </div>
        </div>
    </div>
</nav>

<main class="container-fluid px-4">
    @if(session('success'))
        <div class="alert alert-success rounded-4 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="medical-footer">
    <div class="container-fluid px-4">
        <div class="footer-card">
            <div class="row g-4 align-items-start">

                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="footer-logo">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>

                        <div>
                            <h4 class="mb-0 fw-bold">Medical<span>Care</span></h4>
                            <small>Plateforme de rendez-vous médicaux</small>
                        </div>
                    </div>

                    <p class="footer-text mb-0">
                        Une solution moderne pour réserver, gérer et suivre les rendez-vous médicaux
                        entre patients, médecins et administrateurs.
                    </p>
                </div>

                <div class="col-lg-3">
                    <h6 class="footer-title">Navigation</h6>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard Admin</a>
                            <a href="{{ route('admin.medecins.index') }}" class="footer-link">Médecins</a>
                            <a href="{{ route('admin.users.index') }}" class="footer-link">Utilisateurs</a>
                            <a href="{{ route('admin.rendezvous.index') }}" class="footer-link">Rendez-vous</a>
                        @elseif(auth()->user()->role === 'medecin')
                            <a href="{{ route('medecin.dashboard') }}" class="footer-link">Dashboard Médecin</a>
                            <a href="{{ route('medecin.rendezvous.index') }}" class="footer-link">Planning</a>
                        @else
                            <a href="{{ route('patient.dashboard') }}" class="footer-link">Dashboard Patient</a>
                            <a href="{{ route('patient.medecins.index') }}" class="footer-link">Médecins</a>
                            <a href="{{ route('patient.rendezvous.index') }}" class="footer-link">Mes rendez-vous</a>
                        @endif
                    @else
                        <a href="{{ url('/') }}" class="footer-link">Accueil</a>
                        <a href="{{ route('public.medecins.index') }}" class="footer-link">Médecins</a>
                        <a href="{{ route('login') }}" class="footer-link">Connexion</a>
                        <a href="{{ route('register') }}" class="footer-link">Créer un compte</a>
                    @endauth
                </div>

                <div class="col-lg-3">
                    <h6 class="footer-title">Contact</h6>

                    <div class="footer-contact">
                        <i class="bi bi-envelope"></i>
                        <span>contact@medicalcare.com</span>
                    </div>

                    <div class="footer-contact">
                        <i class="bi bi-telephone"></i>
                        <span>+216 22 000 000</span>
                    </div>

                    <div class="footer-contact">
                        <i class="bi bi-geo-alt"></i>
                        <span>Tunis, Tunisie</span>
                    </div>
                </div>

                <div class="col-lg-2">
                    <h6 class="footer-title">Espace</h6>

                    @auth
                        <div class="footer-user">
                            <i class="bi bi-person-circle"></i>
                            <div>
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ auth()->user()->role }}</small>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light rounded-pill fw-bold px-4">
                            Connexion
                        </a>
                    @endauth
                </div>

            </div>

            <hr class="footer-line">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 footer-bottom">
                <small>© {{ date('Y') }} MedicalCare. Tous droits réservés.</small>
                <small>Réservation médicale simple, rapide et sécurisée.</small>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>