@extends('layouts.app')

@section('title', 'Détails médecin')

@section('content')
<style>
    .doctor-details-hero {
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
    }

    .doctor-profile-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        height: 100%;
    }

    .profile-cover {
        height: 160px;
        background:
            linear-gradient(135deg, rgba(13, 110, 253, 0.90), rgba(0, 188, 212, 0.80)),
            url('https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=900&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .profile-avatar {
        width: 115px;
        height: 115px;
        border-radius: 34px;
        background: white;
        color: #0d6efd;
        border: 6px solid white;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 52px;
        position: absolute;
        left: 50%;
        bottom: -58px;
        transform: translateX(-50%);
    }

    .profile-body {
        padding: 72px 28px 28px;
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

    .info-box {
        background: #f8fbff;
        border-radius: 20px;
        padding: 16px;
        text-align: left;
        margin-top: 20px;
    }

    .info-line {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #edf2f7;
    }

    .info-line:last-child {
        border-bottom: none;
    }

    .info-line i {
        width: 38px;
        height: 38px;
        border-radius: 14px;
        background: #e7f3ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .booking-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .booking-header {
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        color: white;
        padding: 26px 30px;
    }

    .booking-header h4 {
        margin: 0;
        font-weight: 900;
    }

    .booking-body {
        padding: 30px;
    }

    .booking-body .form-control,
    .booking-body textarea {
        border-radius: 16px;
        border: 1px solid #d8e3ef;
        font-weight: 600;
    }

    .booking-body .form-control {
        height: 54px;
    }

    .booking-body .form-control:focus,
    .booking-body textarea:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }

    .form-label {
        font-weight: 800;
        color: #102a43;
    }

    .btn-confirm-booking {
        height: 55px;
        border-radius: 18px;
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        border: none;
        color: white;
        font-weight: 900;
        width: 100%;
        box-shadow: 0 12px 28px rgba(13, 110, 253, 0.22);
    }

    .btn-confirm-booking:hover {
        color: white;
        transform: translateY(-1px);
    }

    .note-box {
        background: #e7f3ff;
        border-radius: 18px;
        padding: 16px;
        color: #0d6efd;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .back-link {
        color: white;
        font-weight: 800;
        text-decoration: none;
    }

    .back-link:hover {
        color: #e7f3ff;
    }
</style>

<div class="doctor-details-hero">
    <a href="{{ route('patient.medecins.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Retour aux médecins
    </a>

    <h1 class="fw-bold mt-3 mb-2">
        Détails du médecin
    </h1>

    <p class="mb-0">
        Consultez les informations du médecin et réservez votre rendez-vous médical.
    </p>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="doctor-profile-card">
            <div class="profile-cover">
                <div class="profile-avatar">
                    <i class="bi bi-person-heart"></i>
                </div>
            </div>

            <div class="profile-body">
                <span class="speciality-pill">
                    <i class="bi bi-heart-pulse"></i>
                    {{ $medecin->specialite->nom }}
                </span>

                <h3 class="fw-bold">
                    Dr. {{ $medecin->user->name }}
                </h3>

                <p class="text-muted">
                    {{ $medecin->bio ?? 'Médecin expérimenté disponible pour vos consultations médicales.' }}
                </p>

                <div class="info-box">
                    <div class="info-line">
                        <i class="bi bi-telephone"></i>
                        <div>
                            <small class="text-muted">Téléphone</small>
                            <div class="fw-bold">{{ $medecin->telephone ?? 'Non disponible' }}</div>
                        </div>
                    </div>

                    <div class="info-line">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <small class="text-muted">Adresse</small>
                            <div class="fw-bold">{{ $medecin->adresse ?? 'Non disponible' }}</div>
                        </div>
                    </div>

                    <div class="info-line">
                        <i class="bi bi-cash-coin"></i>
                        <div>
                            <small class="text-muted">Prix consultation</small>
                            <div class="fw-bold">{{ $medecin->prix_consultation }} DT</div>
                        </div>
                    </div>

                    <div class="info-line">
                        <i class="bi bi-check-circle"></i>
                        <div>
                            <small class="text-muted">Disponibilité</small>
                            <div class="fw-bold text-success">Disponible pour réservation</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="booking-card">
            <div class="booking-header">
                <h4>
                    <i class="bi bi-calendar-plus"></i>
                    Prendre un rendez-vous
                </h4>
                <p class="mb-0 mt-1">
                    Choisissez une date, une heure et indiquez le motif de votre consultation.
                </p>
            </div>

            <div class="booking-body">
                <div class="note-box">
                    <i class="bi bi-info-circle"></i>
                    Votre rendez-vous sera envoyé au médecin pour confirmation.
                </div>

                <form method="POST" action="{{ route('patient.rendezvous.store') }}">
                    @csrf

                    <input type="hidden" name="medecin_id" value="{{ $medecin->id }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date du rendez-vous</label>
                            <input type="date"
                                   name="date_rdv"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Heure du rendez-vous</label>
                            <input type="time"
                                   name="heure_rdv"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Motif</label>
                            <textarea name="motif"
                                      class="form-control"
                                      rows="5"
                                      placeholder="Expliquez brièvement la raison du rendez-vous"></textarea>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-confirm-booking">
                                <i class="bi bi-check-circle"></i>
                                Confirmer la réservation
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-4 text-muted small">
                    <i class="bi bi-shield-check text-primary"></i>
                    Vos informations sont utilisées uniquement pour la gestion de votre rendez-vous.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection