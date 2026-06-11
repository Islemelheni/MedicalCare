<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MedicalCare - Réservation de Rendez-vous Médicaux</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSRF for AI fetch --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #075edb;
            --cyan: #00bcd4;
            --dark: #102a43;
            --muted: #64748b;
            --light: #f7fbff;
            --border: #e2e8f0;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--dark);
            background:
                radial-gradient(circle at 75% 25%, rgba(147, 197, 253, 0.45), transparent 32%),
                radial-gradient(circle at 12% 18%, rgba(186, 230, 253, 0.85), transparent 34%),
                linear-gradient(135deg, #eaf8ff 0%, #dff3ff 45%, #f8fcff 100%);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        .top-navbar {
            background: white;
            padding: 16px 0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #edf2f7;
        }

        .nav-inner {
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
        }

        .brand {
            font-size: 28px;
            font-weight: 900;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 0;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.22);
        }

        .brand .brand-main {
            color: var(--primary);
        }

        .brand .brand-sub {
            color: var(--cyan);
        }

        .nav-link-custom {
            color: #27364a;
            text-decoration: none;
            font-weight: 700;
            margin: 0 12px;
            padding: 0;
            border-radius: 0;
            transition: 0.25s;
        }

        .nav-link-custom:hover {
            color: var(--primary);
            background: transparent;
        }

        .btn-login {
            border: 1px solid rgba(13, 110, 253, 0.25);
            color: var(--primary);
            border-radius: 30px;
            padding: 9px 22px;
            font-weight: 800;
            text-decoration: none;
            background: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-login:hover {
            background: #eaf4ff;
            color: var(--primary);
        }

        .btn-register {
            background: var(--primary);
            color: white;
            border-radius: 30px;
            padding: 10px 24px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-register:hover {
            color: white;
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* HERO */
        .hero {
            min-height: 86vh;
            display: flex;
            align-items: center;
            background:
                radial-gradient(circle at 72% 38%, rgba(147, 197, 253, 0.50), transparent 34%),
                radial-gradient(circle at 15% 85%, rgba(13, 110, 253, 0.12), transparent 30%),
                linear-gradient(135deg, #eaf8ff 0%, #dff3ff 45%, #f8fcff 100%);
            padding: 76px 0 60px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 650px;
            height: 650px;
            background: rgba(147, 197, 253, 0.22);
            border-radius: 50%;
            top: 70px;
            right: -120px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            background: rgba(0, 188, 212, 0.10);
            border-radius: 50%;
            bottom: -90px;
            left: -90px;
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.75);
            color: var(--primary);
            padding: 11px 20px;
            border-radius: 30px;
            font-weight: 900;
            margin-bottom: 22px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }

        .hero h1 {
            font-size: 58px;
            line-height: 1.05;
            font-weight: 900;
            color: #050f2c;
            margin-bottom: 22px;
            letter-spacing: -2px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero p {
            font-size: 18px;
            color: #475569;
            max-width: 650px;
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .search-box {
            background: rgba(255, 255, 255, 0.86);
            border-radius: 24px;
            padding: 18px;
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.10);
            max-width: 880px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
        }

        .search-box .form-control,
        .search-box .form-select {
            height: 54px;
            border-radius: 15px;
            border: 1px solid #d8e3ef;
            font-weight: 600;
        }

        .search-box .form-control:focus,
        .search-box .form-select:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.10);
            border-color: var(--primary);
        }

        .btn-search {
            height: 54px;
            border-radius: 15px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
        }

        .btn-search:hover {
            color: white;
            background: var(--primary-dark);
        }

        .hero-stats h3 {
            color: var(--primary);
        }

        /* HERO REAL PHOTO */
        .hero-card {
            background: transparent;
            border: none;
            box-shadow: none;
            padding: 0;
            position: relative;
        }

        .medical-preview {
            height: 500px;
            border-radius: 36px;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(13, 110, 253, 0.18), rgba(0, 188, 212, 0.12)),
                #ffffff;
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.14);
            border: 12px solid rgba(255, 255, 255, 0.75);
        }

        .doctor-photo-frame {
            width: 100%;
            height: 100%;
            position: relative;
            overflow: hidden;
            border-radius: 26px;
        }

        .doctor-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .doctor-photo-frame::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(13, 110, 253, 0.02),
                rgba(13, 110, 253, 0.34)
            );
        }

        .photo-badge {
            position: absolute;
            top: 24px;
            left: 24px;
            z-index: 4;
            background: rgba(255, 255, 255, 0.94);
            color: var(--primary);
            border-radius: 999px;
            padding: 10px 16px;
            font-weight: 900;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        }

        .photo-info {
            position: absolute;
            left: 24px;
            right: 24px;
            bottom: 24px;
            z-index: 4;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            border-radius: 22px;
            padding: 18px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);
        }

        .photo-info h5 {
            margin: 0;
            font-weight: 900;
            color: #102a43;
        }

        .photo-info p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        /* INFO STRIP */
        .info-strip {
            background: rgba(255, 255, 255, 0.72);
            margin-top: -45px;
            position: relative;
            z-index: 10;
            border-radius: 30px;
            padding: 28px;
            box-shadow: 0 24px 65px rgba(15, 23, 42, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(18px);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            height: 100%;
            background: rgba(255, 255, 255, 0.90);
            padding: 18px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
        }

        .small-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: #e7f3ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            flex-shrink: 0;
        }

        .info-item h5 {
            margin: 0;
            font-weight: 900;
        }

        .info-item p {
            margin: 0;
            color: #6c757d;
        }

        /* VISITOR AI SECTION */
        .visitor-ai-section {
            padding: 70px 0;
            background: linear-gradient(135deg, #f8fbff, #eaf6ff);
        }

        .visitor-ai-card {
            background: white;
            border-radius: 34px;
            padding: 35px;
            box-shadow: 0 24px 65px rgba(15, 23, 42, 0.09);
            border: 1px solid #e5eef8;
            position: relative;
            overflow: hidden;
        }

        .visitor-ai-card::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(13, 110, 253, 0.08);
            right: -90px;
            top: -90px;
        }

        .visitor-ai-content {
            position: relative;
            z-index: 2;
        }

        .visitor-ai-icon {
            width: 72px;
            height: 72px;
            border-radius: 24px;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            box-shadow: 0 16px 35px rgba(13, 110, 253, 0.25);
            margin-bottom: 20px;
        }

        .visitor-ai-card h2 {
            font-size: 38px;
            font-weight: 900;
            color: var(--dark);
            margin-bottom: 14px;
        }

        .visitor-ai-card p {
            color: #64748b;
            font-size: 17px;
            line-height: 1.7;
            max-width: 760px;
        }

        .visitor-ai-box {
            background: #081634;
            color: white;
            border-radius: 26px;
            padding: 24px;
            height: 100%;
            position: relative;
            z-index: 2;
        }

        .visitor-ai-box h5 {
            font-weight: 900;
            margin-bottom: 12px;
        }

        .visitor-ai-suggestion {
            background: rgba(255,255,255,0.09);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 18px;
            padding: 14px;
            margin-bottom: 12px;
            color: rgba(255,255,255,0.86);
            font-weight: 600;
        }

        .visitor-ai-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        /* DOCTOR CARDS */
        .section-title {
            font-size: 38px;
            font-weight: 900;
            color: var(--dark);
        }

        .section-subtitle {
            color: #6c757d;
            font-size: 17px;
        }

        .doctor-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
            height: 100%;
            transition: 0.3s;
            border: 1px solid #eef4fb;
        }

        .doctor-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 45px rgba(13, 110, 253, 0.16);
        }

        .doctor-visual {
            height: 180px;
            background:
                radial-gradient(circle at top right, rgba(13, 110, 253, 0.15), transparent 32%),
                radial-gradient(circle at bottom left, rgba(0, 188, 212, 0.15), transparent 32%),
                linear-gradient(135deg, #f8fbff, #e7f3ff);
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #eef4fb;
        }

        .doctor-visual-icon {
            width: 86px;
            height: 86px;
            border-radius: 26px;
            background: white;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 44px;
            border: 1px solid #dbeafe;
            box-shadow: 0 14px 30px rgba(13, 110, 253, 0.12);
        }

        .doctor-card-body {
            padding: 24px;
        }

        .speciality-badge {
            background: #e7f3ff;
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .cta {
            background:
                radial-gradient(circle at top right, rgba(255,255,255,0.18), transparent 35%),
                linear-gradient(135deg, var(--primary), var(--cyan));
            color: white;
            border-radius: 35px;
            padding: 55px;
            box-shadow: 0 20px 50px rgba(13, 110, 253, 0.18);
        }

        .footer {
            background: var(--dark);
            color: white;
            padding: 35px 0;
        }

        /* FLOATING AI CHAT */
        .welcome-ai-widget {
            position: fixed;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            z-index: 999999;
            font-family: Arial, Helvetica, sans-serif;
        }

        .welcome-ai-button {
            width: 78px;
            height: 78px;
            border-radius: 50% 0 0 50%;
            border: 6px solid white;
            border-right: none;
            background: #dff6f5;
            font-size: 32px;
            box-shadow: 0 16px 42px rgba(15, 23, 42, 0.25);
            cursor: pointer;
        }

        .welcome-ai-button:hover {
            transform: translateX(-4px);
        }

        .welcome-ai-chat {
            position: absolute;
            right: 95px;
            top: 50%;
            transform: translateY(-50%);
            width: 350px;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 22px 60px rgba(15, 23, 42, 0.25);
            border: 1px solid #e5eef8;
            display: none;
        }

        .welcome-ai-chat.show {
            display: block;
        }

        .welcome-ai-header {
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            color: white;
            padding: 16px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-ai-header h6 {
            margin: 0;
            font-weight: 900;
        }

        .welcome-ai-close {
            border: none;
            background: rgba(255,255,255,0.18);
            color: white;
            width: 34px;
            height: 34px;
            border-radius: 12px;
        }

        .welcome-ai-body {
            padding: 16px;
            max-height: 270px;
            overflow-y: auto;
            background: #f8fbff;
        }

        .welcome-ai-message {
            padding: 12px 14px;
            border-radius: 16px;
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .welcome-ai-message.bot {
            background: white;
            color: #102a43;
            border: 1px solid #e5eef8;
        }

        .welcome-ai-message.user {
            background: var(--primary);
            color: white;
            margin-left: 35px;
        }

        .welcome-ai-form {
            display: flex;
            gap: 8px;
            padding: 12px;
            background: white;
            border-top: 1px solid #edf2f7;
        }

        .welcome-ai-form input {
            flex: 1;
            height: 44px;
            border-radius: 14px;
            border: 1px solid #d8e3ef;
            padding: 0 14px;
            outline: none;
            font-size: 14px;
        }

        .welcome-ai-form button {
            width: 46px;
            height: 44px;
            border: none;
            border-radius: 14px;
            background: var(--primary);
            color: white;
        }

        @media(max-width: 992px) {
            .hero h1 {
                font-size: 42px;
            }

            .hero {
                padding: 45px 0;
            }

            .medical-preview {
                height: 390px;
                max-width: 430px;
                margin: auto;
            }
        }

        @media(max-width: 768px) {
            .nav-menu {
                margin-top: 15px;
                width: 100%;
                justify-content: center;
                gap: 8px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 16px;
            }

            .medical-preview {
                height: 330px;
            }

            .photo-badge {
                top: 16px;
                left: 16px;
                font-size: 13px;
            }

            .photo-info {
                left: 16px;
                right: 16px;
                bottom: 16px;
                padding: 14px;
            }

            .visitor-ai-card {
                padding: 24px;
            }

            .visitor-ai-card h2 {
                font-size: 30px;
            }

            .cta {
                padding: 35px 22px;
            }

            .info-item {
                align-items: flex-start;
            }

            .welcome-ai-widget {
                top: auto;
                bottom: 90px;
                transform: none;
            }

            .welcome-ai-button {
                width: 64px;
                height: 64px;
                font-size: 26px;
            }

            .welcome-ai-chat {
                right: 74px;
                width: 292px;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="top-navbar">
    <div class="container">
        <div class="nav-inner d-flex justify-content-between align-items-center flex-wrap">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </span>

                <span>
                    <span class="brand-main">Medical</span>
                    <span class="brand-sub">Care</span>
                </span>
            </a>

            <div class="nav-menu d-flex align-items-center flex-wrap">
                <a href="#medecins" class="nav-link-custom">Médecins</a>
                <a href="#contact" class="nav-link-custom">Contact</a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn-register ms-2">
                            Dashboard
                        </a>
                    @elseif(auth()->user()->role === 'medecin')
                        <a href="{{ route('medecin.dashboard') }}" class="btn-register ms-2">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('patient.dashboard') }}" class="btn-register ms-2">
                            Dashboard
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-login ms-2">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}" class="btn-register ms-2">
                        Créer un compte
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="bi bi-shield-check"></i>
                    Plateforme médicale 24/7
                </div>

                <h1>
                    Prenez rendez-vous avec un <span>médecin</span> en quelques clics
                </h1>

                <p>
                    Trouvez rapidement un médecin, choisissez une spécialité, réservez votre créneau
                    et gérez vos rendez-vous médicaux en toute simplicité.
                </p>

                <div class="search-box">
                    <form action="{{ route('public.medecins.index') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Nom du médecin">
                            </div>

                            <div class="col-md-5">
                                <select name="specialite_id" class="form-select">
                                    <option value="">Choisir une spécialité</option>

                                    @foreach($specialites as $specialite)
                                        <option value="{{ $specialite->id }}">
                                            {{ $specialite->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-search w-100">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="d-flex gap-4 mt-4 flex-wrap hero-stats">
                    <div>
                        <h3 class="fw-bold mb-0">+50</h3>
                        <span class="text-muted">Médecins</span>
                    </div>

                    <div>
                        <h3 class="fw-bold mb-0">24/7</h3>
                        <span class="text-muted">Réservation</span>
                    </div>

                    <div>
                        <h3 class="fw-bold mb-0">100%</h3>
                        <span class="text-muted">Sécurisé</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="medical-preview">
                        <div class="doctor-photo-frame">
                            <img
                                src="https://images.unsplash.com/photo-1551076805-e1869033e561?q=80&w=1200&auto=format&fit=crop"
                                alt="Équipe médicale MedicalCare">

                            <div class="photo-badge">
                                <i class="bi bi-shield-check"></i>
                                Médecins certifiés
                            </div>

                            <div class="photo-info">
                                <h5>Votre santé entre de bonnes mains</h5>
                                <p>Réservez facilement avec des professionnels de santé.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- INFO STRIP --}}
<div class="container">
    <div class="info-strip">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-item">
                    <div class="small-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <div>
                        <h5>Rechercher</h5>
                        <p>Trouvez un médecin par nom ou spécialité.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <div class="small-icon">
                        <i class="bi bi-calendar-plus"></i>
                    </div>
                    <div>
                        <h5>Réserver</h5>
                        <p>Choisissez une date et un horaire disponibles.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <div class="small-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h5>Confirmer</h5>
                        <p>Suivez votre rendez-vous depuis votre espace.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



{{-- MEDECINS --}}
<section id="medecins" class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">Trouvez votre médecin</h2>
            <p class="section-subtitle">
                Consultez les médecins disponibles et réservez votre rendez-vous facilement.
            </p>
        </div>

        <div class="row g-4">
            @forelse($medecins as $medecin)
                <div class="col-md-4">
                    <div class="doctor-card">
                        <div class="doctor-visual">
                            <div class="doctor-visual-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        </div>

                        <div class="doctor-card-body">
                            <span class="speciality-badge">
                                <i class="bi bi-heart-pulse"></i>
                                {{ $medecin->specialite->nom }}
                            </span>

                            <h5 class="fw-bold">
                                Dr. {{ $medecin->user->name }}
                            </h5>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit($medecin->bio ?? 'Médecin disponible pour vos consultations médicales.', 95) }}
                            </p>

                            <p class="fw-bold mb-3">
                                Consultation : {{ $medecin->prix_consultation }} DT
                            </p>

                            @auth
                                @if(auth()->user()->role === 'patient')
                                    <a href="{{ route('patient.medecins.show', $medecin) }}"
                                       class="btn btn-primary rounded-pill px-4">
                                        Prendre RDV
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}"
                                       class="btn btn-primary rounded-pill px-4">
                                        Mon dashboard
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="btn btn-primary rounded-pill px-4">
                                    Prendre RDV
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Aucun médecin disponible pour le moment.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('public.medecins.index') }}"
               class="btn btn-primary rounded-pill px-5 py-3 fw-bold">
                Voir tous les médecins
            </a>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="cta text-center">
            <h2 class="fw-bold mb-3">
                Besoin d’un rendez-vous médical ?
            </h2>

            <p class="mb-4">
                Créez votre compte patient et réservez votre consultation en ligne dès maintenant.
            </p>

            @auth
                <a href="{{ route('dashboard') }}"
                   class="btn btn-light rounded-pill px-5 py-3 fw-bold">
                    Accéder à mon espace
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="btn btn-light rounded-pill px-5 py-3 fw-bold">
                    Créer un compte patient
                </a>
            @endauth
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer id="contact" class="footer">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">MedicalCare</h4>
            <p class="mb-0">
                Plateforme de réservation de rendez-vous médicaux.
            </p>
        </div>

        <div>
            <span class="me-3">
                <i class="bi bi-envelope"></i>
                contact@medicalcare.com
            </span>

            <span>
                <i class="bi bi-telephone"></i>
                +216 22 000 000
            </span>
        </div>
    </div>
</footer>

{{-- WELCOME FLOATING AI CHAT --}}
<div class="welcome-ai-widget">
    <div class="welcome-ai-chat" id="welcomeAiChat">
        <div class="welcome-ai-header">
            <div>
                <h6>Assistant IA Médical</h6>
                <small>Orientation simple et rapide</small>
            </div>

            <button type="button" class="welcome-ai-close" id="welcomeAiClose">
                ×
            </button>
        </div>

        <div class="welcome-ai-body" id="welcomeAiBody">
            <div class="welcome-ai-message bot">
                Bonjour 👋 écrivez votre question. Exemple : “j’ai mal à la poitrine”.
            </div>
        </div>

        <form class="welcome-ai-form" id="welcomeAiForm">
            <input type="text"
                   id="welcomeAiInput"
                   placeholder="Écrivez votre question..."
                   autocomplete="off">

            <button type="submit">➤</button>
        </form>
    </div>

    <button class="welcome-ai-button" id="welcomeAiButton" type="button">
        🤖
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('welcomeAiButton');
        const chat = document.getElementById('welcomeAiChat');
        const close = document.getElementById('welcomeAiClose');
        const form = document.getElementById('welcomeAiForm');
        const input = document.getElementById('welcomeAiInput');
        const body = document.getElementById('welcomeAiBody');

        function addMessage(text, type = 'bot') {
            const div = document.createElement('div');
            div.className = `welcome-ai-message ${type}`;
            div.textContent = text;
            body.appendChild(div);
            body.scrollTop = body.scrollHeight;
        }

        button.addEventListener('click', function () {
            chat.classList.toggle('show');
            input.focus();
        });

        close.addEventListener('click', function () {
            chat.classList.remove('show');
        });

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const message = input.value.trim();

            if (!message) {
                return;
            }

            addMessage(message, 'user');
            input.value = '';

            addMessage('Analyse en cours...', 'bot');

            try {
                const response = await fetch("{{ route('ai.assistant.message') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        message: message
                    })
                });

                const data = await response.json();

                body.lastChild.remove();
                addMessage(data.reply ?? 'Désolé, je n’ai pas compris.', 'bot');
            } catch (error) {
                body.lastChild.remove();
                addMessage('Erreur: vérifiez la route et le controller IA.', 'bot');
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>