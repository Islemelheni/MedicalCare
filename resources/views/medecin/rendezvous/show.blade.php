@extends('layouts.app')

@section('title', 'Détails Rendez-vous')

@section('content')
<style>
    .details-hero {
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

    .details-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -70px;
        top: -70px;
    }

    .details-hero h1,
    .details-hero p,
    .details-hero a {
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

    .patient-profile-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
        padding: 30px;
        height: 100%;
    }

    .patient-icon {
        width: 86px;
        height: 86px;
        border-radius: 28px;
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin-bottom: 18px;
    }

    .info-line {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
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

    .details-card {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        height: 100%;
    }

    .details-card-header {
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        color: white;
        padding: 26px 30px;
    }

    .details-card-header h3 {
        margin: 0;
        font-weight: 900;
    }

    .details-card-body {
        padding: 30px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 30px;
        padding: 9px 15px;
        font-size: 14px;
        font-weight: 900;
    }

    .status-pending {
        background: #fff4d6;
        color: #9a6700;
    }

    .status-confirmed {
        background: #dcfce7;
        color: #166534;
    }

    .status-cancelled {
        background: #e5e7eb;
        color: #374151;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .motif-box {
        background: #f8fbff;
        border-radius: 22px;
        border: 1px solid #eef4fb;
        padding: 22px;
        color: #475569;
        line-height: 1.7;
        margin: 22px 0;
    }

    .action-zone {
        background: #f8fbff;
        border-radius: 22px;
        padding: 20px;
        margin-top: 20px;
    }

    .btn-action {
        border-radius: 30px;
        font-weight: 900;
        padding: 11px 22px;
    }

    @media(max-width: 768px) {
        .details-hero {
            padding: 32px 24px;
        }

        .info-line {
            flex-direction: column;
            gap: 5px;
        }

        .info-line strong {
            text-align: left;
        }
    }
</style>

<div class="details-hero">
    <a href="{{ route('medecin.rendezvous.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Retour au planning
    </a>

    <h1 class="fw-bold mt-3 mb-2">
        Détails du rendez-vous
    </h1>

    <p class="mb-0">
        Consultez les informations du patient et traitez la demande de rendez-vous.
    </p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="patient-profile-card">
            <div class="patient-icon">
                <i class="bi bi-person"></i>
            </div>

            <h4 class="fw-bold mb-1">
                {{ $rendezVous->patient->name }}
            </h4>

            <p class="text-muted mb-4">
                Patient
            </p>

            <div class="info-line">
                <span>Email</span>
                <strong>{{ $rendezVous->patient->email }}</strong>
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
        <div class="details-card">
            <div class="details-card-header">
                <h3>
                    <i class="bi bi-calendar-heart"></i>
                    Informations de la consultation
                </h3>
                <p class="mb-0 mt-1">
                    Vérifiez le motif avant de confirmer ou refuser.
                </p>
            </div>

            <div class="details-card-body">
                <div class="mb-3">
                    <span class="fw-bold me-2">Statut actuel :</span>

                    @if($rendezVous->status === 'pending')
                        <span class="status-badge status-pending">
                            <i class="bi bi-hourglass-split"></i>
                            En attente
                        </span>
                    @elseif($rendezVous->status === 'confirmed')
                        <span class="status-badge status-confirmed">
                            <i class="bi bi-check-circle"></i>
                            Confirmé
                        </span>
                    @elseif($rendezVous->status === 'cancelled')
                        <span class="status-badge status-cancelled">
                            <i class="bi bi-x-circle"></i>
                            Annulé
                        </span>
                    @else
                        <span class="status-badge status-rejected">
                            <i class="bi bi-slash-circle"></i>
                            Refusé
                        </span>
                    @endif
                </div>

                <h5 class="fw-bold mt-4">
                    <i class="bi bi-chat-left-text text-primary"></i>
                    Motif du rendez-vous
                </h5>

                <div class="motif-box">
                    {{ $rendezVous->motif ?? 'Aucun motif indiqué.' }}
                </div>

                <div class="action-zone">
                    <h5 class="fw-bold mb-3">
                        Actions disponibles
                    </h5>

                    @if($rendezVous->status === 'pending')
                        <form method="POST"
                              action="{{ route('medecin.rendezvous.confirm', $rendezVous) }}"
                              class="d-inline">
                            @csrf
                            @method('PATCH')

                            <button class="btn btn-success btn-action">
                                <i class="bi bi-check-circle"></i>
                                Confirmer
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('medecin.rendezvous.reject', $rendezVous) }}"
                              class="d-inline">
                            @csrf
                            @method('PATCH')

                            <button class="btn btn-danger btn-action">
                                <i class="bi bi-x-circle"></i>
                                Refuser
                            </button>
                        </form>
                    @else
                        <p class="text-muted mb-0">
                            Ce rendez-vous ne nécessite aucune action supplémentaire.
                        </p>
                    @endif

                    <a href="{{ route('medecin.rendezvous.index') }}"
                       class="btn btn-secondary btn-action">
                        Retour
                    </a>
                </div>

                <div class="mt-4 text-muted small">
                    <i class="bi bi-shield-check text-primary"></i>
                    Les informations patient doivent être utilisées uniquement pour la consultation médicale.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection