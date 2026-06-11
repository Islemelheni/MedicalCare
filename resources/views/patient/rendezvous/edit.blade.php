@extends('layouts.app')

@section('title', 'Modifier rendez-vous')

@section('content')
<style>
    .edit-hero {
        background:
            linear-gradient(135deg, rgba(13, 110, 253, 0.94), rgba(0, 188, 212, 0.86)),
            url('https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=1600&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        border-radius: 34px;
        padding: 42px;
        color: white;
        margin-bottom: 28px;
        box-shadow: 0 22px 55px rgba(13, 110, 253, 0.22);
        position: relative;
        overflow: hidden;
    }

    .edit-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -70px;
        top: -70px;
    }

    .edit-hero h1,
    .edit-hero p,
    .edit-hero a {
        position: relative;
        z-index: 2;
    }

    .back-link {
        color: white;
        font-weight: 900;
        text-decoration: none;
    }

    .back-link:hover {
        color: #e7f3ff;
    }

    .edit-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        overflow: hidden;
    }

    .edit-card-header {
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        color: white;
        padding: 26px 30px;
    }

    .edit-card-header h3 {
        margin: 0;
        font-weight: 900;
    }

    .edit-card-body {
        padding: 30px;
    }

    .current-rdv-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        padding: 28px;
        height: 100%;
    }

    .current-icon {
        width: 78px;
        height: 78px;
        border-radius: 24px;
        background: linear-gradient(135deg, #e7f3ff, #d9f7ff);
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        margin-bottom: 18px;
    }

    .info-line {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #edf2f7;
    }

    .info-line:last-child {
        border-bottom: none;
    }

    .info-line span {
        color: #64748b;
        font-weight: 700;
    }

    .info-line strong {
        color: #102a43;
        text-align: right;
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
        margin-bottom: 20px;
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
</style>

<div class="edit-hero">
    <a href="{{ route('patient.rendezvous.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Retour à mes rendez-vous
    </a>

    <h1 class="fw-bold mt-3 mb-2">
        Modifier le rendez-vous
    </h1>

    <p class="mb-0">
        Changez le médecin, la date, l’heure ou le motif de votre réservation.
    </p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="current-rdv-card">
            <div class="current-icon">
                <i class="bi bi-calendar-heart"></i>
            </div>

            <h4 class="fw-bold mb-3">Rendez-vous actuel</h4>

            <div class="info-line">
                <span>Médecin</span>
                <strong>Dr. {{ $rendezVous->medecin->user->name }}</strong>
            </div>

            <div class="info-line">
                <span>Spécialité</span>
                <strong>{{ $rendezVous->medecin->specialite->nom }}</strong>
            </div>

            <div class="info-line">
                <span>Date</span>
                <strong>{{ $rendezVous->date_rdv }}</strong>
            </div>

            <div class="info-line">
                <span>Heure</span>
                <strong>{{ substr($rendezVous->heure_rdv, 0, 5) }}</strong>
            </div>

            <div class="info-line">
                <span>Statut</span>
                <strong>{{ $rendezVous->status }}</strong>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="edit-card">
            <div class="edit-card-header">
                <h3>
                    <i class="bi bi-pencil-square"></i>
                    Formulaire de modification
                </h3>
                <p class="mb-0 mt-1">
                    Après modification, le statut du rendez-vous revient en attente.
                </p>
            </div>

            <div class="edit-card-body">
                <div class="note-box">
                    <i class="bi bi-info-circle"></i>
                    Choisissez un créneau non réservé pour éviter les chevauchements.
                </div>

                <form method="POST" action="{{ route('patient.rendezvous.update', $rendezVous) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Médecin</label>
                        <select name="medecin_id" class="form-select" required>
                            @foreach($medecins as $medecin)
                                <option value="{{ $medecin->id }}"
                                    @selected($rendezVous->medecin_id == $medecin->id)>
                                    Dr. {{ $medecin->user->name }} — {{ $medecin->specialite->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date"
                                   name="date_rdv"
                                   class="form-control"
                                   value="{{ $rendezVous->date_rdv }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Heure</label>
                            <input type="time"
                                   name="heure_rdv"
                                   class="form-control"
                                   value="{{ substr($rendezVous->heure_rdv, 0, 5) }}"
                                   required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Motif</label>
                            <textarea name="motif"
                                      class="form-control"
                                      rows="5"
                                      placeholder="Expliquez brièvement la raison du rendez-vous">{{ $rendezVous->motif }}</textarea>
                        </div>

                        <div class="col-12 d-flex gap-2 flex-wrap">
                            <button class="btn btn-save">
                                <i class="bi bi-check-circle"></i>
                                Enregistrer les modifications
                            </button>

                            <a href="{{ route('patient.rendezvous.index') }}"
                               class="btn btn-secondary btn-back d-flex align-items-center">
                                Retour
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection