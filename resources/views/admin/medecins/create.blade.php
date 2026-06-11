@extends('layouts.app')

@section('title', 'Ajouter Médecin')

@section('content')
<style>
   .form-hero {
    background:
        radial-gradient(circle at 92% 10%, rgba(255,255,255,0.22), transparent 24%),
        linear-gradient(135deg, rgba(13, 110, 253, 0.78), rgba(0, 188, 212, 0.62)),
        url('https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=1600&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    border-radius: 34px;
    padding: 42px;
    color: white;
    margin-bottom: 28px;
    box-shadow: 0 22px 55px rgba(13, 110, 253, 0.18);
    position: relative;
    overflow: hidden;
}

    .form-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -70px;
        top: -70px;
    }

    .form-hero h1,
    .form-hero p,
    .form-hero a {
        position: relative;
        z-index: 2;
    }

    .back-link {
        color: white;
        text-decoration: none;
        font-weight: 900;
    }

    .back-link:hover {
        color: #e7f3ff;
    }

    .form-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        overflow: hidden;
    }

    .form-card-header {
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        color: white;
        padding: 26px 30px;
    }

    .form-card-header h3 {
        margin: 0;
        font-weight: 900;
    }

    .form-card-body {
        padding: 30px;
    }

    .form-label {
        font-weight: 900;
        color: #102a43;
    }

    .form-control,
    .form-select {
        height: 54px;
        border-radius: 16px;
        border: 1px solid #d8e3ef;
        font-weight: 600;
    }

    textarea.form-control {
        height: auto;
    }

    .form-control:focus,
    .form-select:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }

    .note-box {
        background: #e7f3ff;
        color: #0d6efd;
        border-radius: 18px;
        padding: 16px;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .side-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        padding: 28px;
        height: 100%;
    }

    .side-icon {
        width: 82px;
        height: 82px;
        border-radius: 26px;
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        margin-bottom: 18px;
    }

    .btn-save {
        height: 54px;
        border-radius: 18px;
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        border: none;
        color: white;
        font-weight: 900;
        padding: 0 28px;
    }

    .btn-save:hover {
        color: white;
        transform: translateY(-1px);
    }

    .btn-back {
        height: 54px;
        border-radius: 18px;
        font-weight: 900;
        padding: 0 28px;
    }

    .active-switch {
        background: #f8fbff;
        border-radius: 18px;
        padding: 16px;
        border: 1px solid #eef4fb;
    }
</style>

<div class="form-hero">
    <a href="{{ route('admin.medecins.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Retour à la liste
    </a>

    <h1 class="fw-bold mt-3 mb-2">
        Ajouter un médecin
    </h1>

  
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-card-header">
                <h3>
                    <i class="bi bi-person-plus"></i>
                    Informations du médecin
                </h3>
                <p class="mb-0 mt-1">
                    Remplissez les champs nécessaires pour créer le compte.
                </p>
            </div>

            <div class="form-card-body">
                <div class="note-box">
                    <i class="bi bi-info-circle"></i>
                    Le compte créé aura automatiquement le rôle médecin.
                </div>

                <form method="POST" action="{{ route('admin.medecins.store') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Spécialité</label>
                            <select name="specialite_id" class="form-select" required>
                                <option value="">Choisir une spécialité</option>
                                @foreach($specialites as $specialite)
                                    <option value="{{ $specialite->id }}">
                                        {{ $specialite->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Prix consultation</label>
                            <input type="number" step="0.01" name="prix_consultation" class="form-control" required value="{{ old('prix_consultation') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" class="form-control" rows="5">{{ old('bio') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="active-switch">
                                <input type="checkbox" name="actif" checked>
                                <label class="fw-bold ms-2">Compte médecin actif</label>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-2 flex-wrap mt-3">
                            <button class="btn btn-save">
                                <i class="bi bi-check-circle"></i>
                                Enregistrer
                            </button>

                            <a href="{{ route('admin.medecins.index') }}" class="btn btn-secondary btn-back d-flex align-items-center">
                                Retour
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="side-card">
            <div class="side-icon">
                <i class="bi bi-person-heart"></i>
            </div>

            <h4 class="fw-bold">Nouveau médecin</h4>
            <p class="text-muted">
                Après création, le médecin pourra se connecter avec son email et son mot de passe.
            </p>

            <hr>

            <p class="mb-2">
                <i class="bi bi-check-circle text-success"></i>
                Gestion du planning
            </p>

            <p class="mb-2">
                <i class="bi bi-check-circle text-success"></i>
                Confirmation des rendez-vous
            </p>

            <p class="mb-0">
                <i class="bi bi-check-circle text-success"></i>
                Consultation des patients
            </p>
        </div>
    </div>
</div>
@endsection