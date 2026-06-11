<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - MedicalCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background:
                linear-gradient(120deg, rgba(13, 110, 253, 0.82), rgba(0, 188, 212, 0.72)),
                url('https://images.unsplash.com/photo-1538108149393-fbbd81895907?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .auth-card {
            width: 100%;
            max-width: 1050px;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.22);
        }

        .auth-left {
            background:
                linear-gradient(rgba(13, 110, 253, 0.70), rgba(0, 188, 212, 0.62)),
                url('https://images.unsplash.com/photo-1582750433449-648ed127bb54?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 55px;
            min-height: 620px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 30px;
            font-weight: 900;
            color: white;
            text-decoration: none;
        }

        .brand span {
            color: #d9fbff;
        }

        .auth-left h1 {
            font-size: 42px;
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .auth-left p {
            font-size: 17px;
            opacity: 0.95;
        }

        .auth-right {
            padding: 55px;
        }

        .auth-title {
            font-size: 34px;
            font-weight: 900;
            color: #102a43;
        }

        .auth-subtitle {
            color: #6c757d;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 700;
            color: #253858;
        }

        .form-control {
            height: 54px;
            border-radius: 15px;
            border: 1px solid #d8e3ef;
            padding-left: 18px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b9bb0;
        }

        .btn-auth {
            height: 55px;
            border-radius: 16px;
            background: linear-gradient(135deg, #0d6efd, #00bcd4);
            border: none;
            color: white;
            font-weight: 800;
            width: 100%;
            box-shadow: 0 12px 25px rgba(13, 110, 253, 0.25);
        }

        .btn-auth:hover {
            color: white;
            transform: translateY(-1px);
        }

        .auth-link {
            color: #0d6efd;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        .error-box {
            background: #fff1f1;
            color: #b42318;
            border-radius: 14px;
            padding: 12px 15px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .back-home {
            color: white;
            text-decoration: none;
            font-weight: 700;
        }

        .back-home:hover {
            color: #d9fbff;
        }

        @media(max-width: 992px) {
            .auth-left {
                min-height: 350px;
                padding: 35px;
            }

            .auth-right {
                padding: 35px;
            }

            .auth-left h1 {
                font-size: 34px;
            }
        }

        @media(max-width: 576px) {
            .auth-wrapper {
                padding: 15px;
            }

            .auth-card {
                border-radius: 22px;
            }

            .auth-right {
                padding: 28px 22px;
            }

            .auth-title {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="row g-0">

            <div class="col-lg-5">
                <div class="auth-left">
                    <div>
                        <a href="{{ url('/') }}" class="brand">
                            Medical<span>Care</span>
                        </a>
                    </div>

                    <div>
                        <h1>Bienvenue sur votre espace médical</h1>
                        <p>
                            Connectez-vous pour gérer vos rendez-vous, consulter votre planning
                            et accéder à votre espace personnel.
                        </p>
                    </div>

                    <div>
                        <a href="{{ url('/') }}" class="back-home">
                            <i class="bi bi-arrow-left"></i>
                            Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="auth-right">
                    <h2 class="auth-title">Connexion</h2>
                    <p class="auth-subtitle">
                        Entrez vos informations pour accéder à votre compte.
                    </p>

                    @if ($errors->any())
                        <div class="error-box">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Adresse email</label>
                            <div class="input-icon">
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       placeholder="exemple@email.com"
                                       required
                                       autofocus>
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <div class="input-icon">
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Votre mot de passe"
                                       required>
                                <i class="bi bi-lock"></i>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <label class="d-flex align-items-center gap-2">
                                <input type="checkbox" name="remember">
                                <span>Se souvenir de moi</span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-auth">
                            Se connecter
                        </button>

                        <div class="text-center mt-4">
                            <span class="text-muted">Vous n'avez pas de compte ?</span>
                            <a href="{{ route('register') }}" class="auth-link">
                                Créer un compte
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>