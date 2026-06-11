@extends('layouts.app')

@section('title', 'Liste des médecins')

@section('content')
<style>
    .doctors-hero {
        background:
            linear-gradient(135deg, rgba(13, 110, 253, 0.94), rgba(0, 188, 212, 0.86)),
            url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1600&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        border-radius: 34px;
        padding: 46px;
        color: white;
        margin-bottom: 28px;
        box-shadow: 0 22px 55px rgba(13, 110, 253, 0.22);
        position: relative;
        overflow: hidden;
    }

    .doctors-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -60px;
        top: -60px;
    }

    .doctors-hero h1 {
        font-weight: 900;
        font-size: 40px;
        margin-bottom: 12px;
        position: relative;
        z-index: 2;
    }

    .doctors-hero p {
        max-width: 700px;
        opacity: 0.95;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }

    .search-panel {
        background: white;
        border-radius: 26px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
        padding: 24px;
        margin-bottom: 28px;
    }

    .search-panel .form-control,
    .search-panel .form-select {
        height: 54px;
        border-radius: 16px;
        border: 1px solid #d8e3ef;
        font-weight: 600;
    }

    .search-panel .form-control:focus,
    .search-panel .form-select:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }

    .btn-search-medical {
        height: 54px;
        border-radius: 16px;
        font-weight: 900;
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        border: none;
        color: white;
    }

    .btn-search-medical:hover {
        color: white;
        transform: translateY(-1px);
    }

    .doctor-card-modern {
        background: white;
        border-radius: 28px;
        overflow: hidden;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
        transition: 0.25s;
        height: 100%;
    }

    .doctor-card-modern:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 55px rgba(13, 110, 253, 0.16);
    }

    .doctor-cover {
        height: 115px;
        background:
            linear-gradient(135deg, rgba(13, 110, 253, 0.95), rgba(0, 188, 212, 0.82)),
            url('https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=900&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .doctor-avatar-big {
        width: 92px;
        height: 92px;
        border-radius: 28px;
        background: white;
        color: #0d6efd;
        border: 5px solid white;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        position: absolute;
        left: 50%;
        bottom: -46px;
        transform: translateX(-50%);
    }

    .doctor-card-body {
        padding: 60px 24px 24px;
        text-align: center;
    }

    .speciality-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #e7f3ff;
        color: #0d6efd;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 900;
        margin-bottom: 14px;
    }

    .doctor-name {
        font-weight: 900;
        color: #102a43;
        margin-bottom: 8px;
    }

    .doctor-bio {
        color: #64748b;
        min-height: 70px;
        line-height: 1.6;
    }

    .doctor-meta {
        background: #f8fbff;
        border-radius: 18px;
        padding: 14px;
        margin: 18px 0;
    }

    .doctor-meta-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .doctor-meta-item:last-child {
        margin-bottom: 0;
    }

    .doctor-meta-item span {
        color: #64748b;
    }

    .doctor-meta-item strong {
        color: #102a43;
    }

    .btn-details {
        border-radius: 30px;
        padding: 11px 20px;
        font-weight: 900;
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        border: none;
        color: white;
        width: 100%;
    }

    .btn-details:hover {
        color: white;
        transform: translateY(-1px);
    }

    .empty-doctors {
        background: white;
        border-radius: 26px;
        padding: 44px;
        text-align: center;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
    }

    .empty-doctors i {
        font-size: 56px;
        color: #0d6efd;
        margin-bottom: 16px;
    }
</style>

<div class="doctors-hero">
    <h1>Nos médecins</h1>
    <p>
        Recherchez un médecin par nom ou spécialité, consultez les informations importantes
        et réservez votre rendez-vous en quelques clics.
    </p>
</div>

<div class="search-panel">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-bold">Nom du médecin</label>
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Ex: Ahmed, Sarra..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-5">
            <label class="form-label fw-bold">Spécialité</label>
            <select name="specialite_id" class="form-select">
                <option value="">Toutes les spécialités</option>

                @foreach($specialites as $specialite)
                    <option value="{{ $specialite->id }}"
                        @selected(request('specialite_id') == $specialite->id)>
                        {{ $specialite->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-search-medical w-100">
                <i class="bi bi-search"></i>
                Filtrer
            </button>
        </div>
    </form>
</div>

<div class="row g-4">
    @forelse($medecins as $medecin)
        <div class="col-xl-4 col-md-6">
            <div class="doctor-card-modern">
                <div class="doctor-cover">
                    <div class="doctor-avatar-big">
                        <i class="bi bi-person-heart"></i>
                    </div>
                </div>

                <div class="doctor-card-body">
                    <span class="speciality-pill">
                        <i class="bi bi-heart-pulse"></i>
                        {{ $medecin->specialite->nom }}
                    </span>

                    <h4 class="doctor-name">
                        Dr. {{ $medecin->user->name }}
                    </h4>

                    <p class="doctor-bio">
                        {{ \Illuminate\Support\Str::limit($medecin->bio ?? 'Médecin expérimenté disponible pour vos consultations médicales.', 105) }}
                    </p>

                    <div class="doctor-meta">
                        <div class="doctor-meta-item">
                            <span><i class="bi bi-cash-coin"></i> Prix</span>
                            <strong>{{ $medecin->prix_consultation }} DT</strong>
                        </div>

                        <div class="doctor-meta-item">
                            <span><i class="bi bi-geo-alt"></i> Adresse</span>
                            <strong>{{ $medecin->adresse ?? 'Non disponible' }}</strong>
                        </div>

                        <div class="doctor-meta-item">
                            <span><i class="bi bi-telephone"></i> Téléphone</span>
                            <strong>{{ $medecin->telephone ?? 'N/A' }}</strong>
                        </div>
                    </div>

                    <a href="{{ route('patient.medecins.show', $medecin) }}"
                       class="btn btn-details">
                        Voir détails et réserver
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty-doctors">
                <i class="bi bi-person-x"></i>
                <h4 class="fw-bold">Aucun médecin trouvé</h4>
                <p class="text-muted mb-0">
                    Essayez de modifier le nom ou la spécialité recherchée.
                </p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $medecins->links() }}
</div>
@endsection