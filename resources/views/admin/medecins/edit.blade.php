@extends('layouts.app')

@section('title', 'Modifier Médecin')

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

    .profile-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        padding: 28px;
        height: 100%;
    }

    .profile-icon {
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

    .info-line {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #edf2f7;
    }

    .info-line span {
        color: #64748b;
        font-weight: 700;
    }

    .info-line strong {
        color: #102a43;
        text-align: right;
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
        Modifier médecin
    </h1>

   
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-card-header">
                <h3>
                    <i class="bi bi-pencil-square"></i>
                    Formulaire de modification
                </h3>
                <p class="mb-0 mt-1">
                    Laissez le mot de passe vide si vous ne souhaitez pas le changer.
                </p>
            </div>

            <div class="form-card-body">
                <div class="note-box">
                    <i class="bi bi-info-circle"></i>
                    Les modifications seront appliquées au compte utilisateur et au profil médecin.
                </div>

                <form method="POST" action="{{ route('admin.medecins.update', $medecin) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="name" class="form-control" required
                                   value="{{ old('name', $medecin->user->name) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required
                                   value="{{ old('email', $medecin->user->email) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control">
                            <small class="text-muted">Laisser vide si vous ne voulez pas changer.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Spécialité</label>
                            <select name="specialite_id" class="form-select" required>
                                @foreach($specialites as $specialite)
                                    <option value="{{ $specialite->id }}"
                                        @selected($medecin->specialite_id == $specialite->id)>
                                        {{ $specialite->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control"
                                   value="{{ old('telephone', $medecin->telephone) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Prix consultation</label>
                            <input type="number" step="0.01" name="prix_consultation" class="form-control" required
                                   value="{{ old('prix_consultation', $medecin->prix_consultation) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="adresse" class="form-control"
                                   value="{{ old('adresse', $medecin->adresse) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" class="form-control" rows="5">{{ old('bio', $medecin->bio) }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="active-switch">
                                <input type="checkbox" name="actif" @checked($medecin->actif)>
                                <label class="fw-bold ms-2">Compte médecin actif</label>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-2 flex-wrap mt-3">
                            <button class="btn btn-save">
                                <i class="bi bi-check-circle"></i>
                                Modifier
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
        <div class="profile-card">
            <div class="profile-icon">
                <i class="bi bi-person-heart"></i>
            </div>

            <h4 class="fw-bold mb-1">Dr. {{ $medecin->user->name }}</h4>
            <p class="text-muted mb-3">{{ $medecin->user->email }}</p>

            <div class="info-line">
                <span>Spécialité</span>
                <strong>{{ $medecin->specialite->nom }}</strong>
            </div>

            <div class="info-line">
                <span>Téléphone</span>
                <strong>{{ $medecin->telephone ?? '-' }}</strong>
            </div>

            <div class="info-line">
                <span>Prix</span>
                <strong>{{ $medecin->prix_consultation }} DT</strong>
            </div>

            <div class="info-line">
                <span>Actif</span>
                <strong>{{ $medecin->actif ? 'Oui' : 'Non' }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection