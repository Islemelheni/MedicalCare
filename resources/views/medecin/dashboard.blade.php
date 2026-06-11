@extends('layouts.app')

@section('title', 'Dashboard Médecin')

@section('content')

<style>
    :root {
        --doctor-primary: #0d6efd;
        --doctor-cyan: #00bcd4;
        --doctor-dark: #0f172a;
        --doctor-muted: #64748b;
        --doctor-soft: #f5f9ff;
        --doctor-border: #dbeafe;
        --doctor-green: #16a34a;
        --doctor-orange: #f97316;
        --doctor-purple: #7c3aed;
        --doctor-red: #dc2626;
    }

    .med-dashboard {
        min-height: 100vh;
        padding: 18px 0 35px;
        background:
            radial-gradient(circle at 12% 10%, rgba(186, 230, 253, 0.95), transparent 32%),
            radial-gradient(circle at 88% 18%, rgba(147, 197, 253, 0.55), transparent 34%),
            radial-gradient(circle at 50% 100%, rgba(13, 110, 253, 0.08), transparent 35%),
            linear-gradient(135deg, #eaf8ff 0%, #dff3ff 45%, #f8fcff 100%);
    }

    .doctor-shell {
        background: linear-gradient(135deg, rgba(234, 248, 255, 0.88), rgba(223, 243, 255, 0.86));
        border: 1px solid rgba(191, 219, 254, 0.75);
        border-radius: 36px;
        padding: 18px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, 0.08);
        backdrop-filter: blur(16px);
    }

    .doctor-hero {
        position: relative;
        overflow: hidden;
        border-radius: 32px;
        padding: 42px;
        color: white;
        margin-bottom: 24px;
        background:
            linear-gradient(135deg, rgba(8, 22, 52, 0.90), rgba(13, 110, 253, 0.78), rgba(0, 188, 212, 0.62)),
            url('https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=1600&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        box-shadow: 0 26px 60px rgba(13, 110, 253, 0.24);
    }

    .doctor-hero::before {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        right: -130px;
        top: -130px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.12);
    }

    .doctor-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        left: 45%;
        bottom: -115px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.10);
    }

    .doctor-hero-content,
    .hero-panel {
        position: relative;
        z-index: 2;
    }

    .doctor-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.24);
        padding: 9px 16px;
        border-radius: 999px;
        font-weight: 900;
        margin-bottom: 16px;
        backdrop-filter: blur(12px);
    }

    .doctor-hero h1 {
        font-size: 44px;
        line-height: 1.12;
        font-weight: 950;
        margin-bottom: 12px;
        letter-spacing: -1px;
    }

    .doctor-hero p {
        max-width: 750px;
        color: rgba(255, 255, 255, 0.88);
        font-size: 17px;
        line-height: 1.7;
        margin-bottom: 0;
        font-weight: 600;
    }

    .doctor-hero-actions {
        margin-top: 24px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-hero {
        border-radius: 999px;
        font-weight: 900;
        padding: 12px 22px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .hero-panel {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 30px;
        padding: 24px;
        backdrop-filter: blur(14px);
        height: 100%;
        min-height: 230px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .hero-panel-icon {
        width: 82px;
        height: 82px;
        border-radius: 28px;
        background: rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin-bottom: 18px;
    }

    /* CLEAN STATS CARDS */
    .stat-doctor {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        padding: 24px;
        height: 100%;
        min-height: 150px;
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(219, 234, 254, 0.95);
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.06);
        backdrop-filter: blur(12px);
        transition: 0.25s ease;
        color: #102a43;
    }

    .stat-doctor:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 48px rgba(13, 110, 253, 0.13);
    }

    .stat-doctor::after {
        content: "";
        position: absolute;
        width: 120px;
        height: 120px;
        right: -45px;
        top: -45px;
        border-radius: 50%;
        opacity: 0.12;
    }

    .stat-doctor h5 {
        position: relative;
        z-index: 2;
        font-size: 14px;
        color: #64748b;
        margin-bottom: 12px;
        font-weight: 900;
    }

    .stat-doctor h2 {
        position: relative;
        z-index: 2;
        font-size: 44px;
        line-height: 1;
        font-weight: 950;
        margin: 0;
    }

    .stat-doctor p {
        position: relative;
        z-index: 2;
        margin: 8px 0 0;
        color: #64748b;
        font-weight: 700;
        font-size: 14px;
    }

    .stat-doctor i {
        position: absolute;
        right: 22px;
        bottom: 22px;
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        opacity: 1;
    }

    .gradient-blue h2 { color: #2563eb; }
    .gradient-blue i {
        background: #e7f0ff;
        color: #2563eb;
    }
    .gradient-blue::after { background: #2563eb; }

    .gradient-green h2 { color: #16a34a; }
    .gradient-green i {
        background: #dcfce7;
        color: #16a34a;
    }
    .gradient-green::after { background: #16a34a; }

    .gradient-orange h2 { color: #f97316; }
    .gradient-orange i {
        background: #fff4d6;
        color: #f97316;
    }
    .gradient-orange::after { background: #f97316; }

    .gradient-purple h2 { color: #7c3aed; }
    .gradient-purple i {
        background: #f3e8ff;
        color: #7c3aed;
    }
    .gradient-purple::after { background: #7c3aed; }

    .quick-card {
        background: rgba(255, 255, 255, 0.82);
        border-radius: 26px;
        padding: 24px;
        border: 1px solid rgba(219, 234, 254, 0.95);
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.06);
        backdrop-filter: blur(12px);
        height: 100%;
        text-decoration: none;
        color: #102a43;
        transition: 0.25s ease;
        display: block;
        position: relative;
        overflow: hidden;
    }

    .quick-card::after {
        content: "";
        position: absolute;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        right: -45px;
        top: -45px;
        background: rgba(13, 110, 253, 0.08);
    }

    .quick-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 24px 55px rgba(13,110,253,0.13);
        color: var(--doctor-primary);
    }

    .quick-icon {
        width: 60px;
        height: 60px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e7f3ff;
        color: var(--doctor-primary);
        font-size: 28px;
        margin-bottom: 15px;
        position: relative;
        z-index: 2;
    }

    .quick-card.success .quick-icon {
        background: #dcfce7;
        color: #166534;
    }

    .quick-card.warning .quick-icon {
        background: #fff4d6;
        color: #9a6700;
    }

    .quick-card h5,
    .quick-card p {
        position: relative;
        z-index: 2;
    }

    .doctor-panel,
    .side-card,
    .health-note {
        background: rgba(255, 255, 255, 0.82);
        border-radius: 30px;
        border: 1px solid rgba(219, 234, 254, 0.95);
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.06);
        backdrop-filter: blur(12px);
        overflow: hidden;
        height: 100%;
    }

    .panel-header-modern {
        padding: 24px 28px;
        border-bottom: 1px solid #dbeafe;
        background: linear-gradient(180deg, rgba(248, 251, 255, 0.95), rgba(234, 248, 255, 0.85));
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .panel-header-modern h4 {
        margin: 0;
        font-weight: 950;
        color: #102a43;
    }

    .appointment-head {
        display: grid;
        grid-template-columns: 1.55fr 1fr 1fr 1fr 1.9fr;
        gap: 18px;
        padding: 14px 28px;
        background: rgba(248, 251, 255, 0.75);
        border-bottom: 1px solid #dbeafe;
        color: #64748b;
        font-size: 12px;
        font-weight: 950;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .appointment-row {
        padding: 20px 28px;
        border-bottom: 1px solid #e7f0ff;
        display: grid;
        grid-template-columns: 1.55fr 1fr 1fr 1fr 1.9fr;
        gap: 18px;
        align-items: center;
        transition: 0.2s ease;
    }

    .appointment-row:hover {
        background: rgba(234, 248, 255, 0.72);
    }

    .appointment-row:last-child {
        border-bottom: none;
    }

    .patient-block {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .patient-avatar {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: linear-gradient(135deg, #e7f3ff, #d9f7ff);
        color: var(--doctor-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
    }

    .label-small {
        color: #64748b;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 4px;
        display: none;
    }

    .value-text {
        font-weight: 900;
        color: #102a43;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 900;
        white-space: nowrap;
    }

    .status-pending { background: #fff4d6; color: #9a6700; }
    .status-confirmed { background: #dcfce7; color: #166534; }
    .status-cancelled { background: #e5e7eb; color: #374151; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .actions-wrap {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-action {
        border-radius: 999px;
        font-weight: 800;
        padding: 8px 14px;
    }

    .side-card {
        padding: 28px;
    }

    .doctor-profile-icon {
        width: 84px;
        height: 84px;
        border-radius: 28px;
        background: linear-gradient(135deg, var(--doctor-primary), var(--doctor-cyan));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        margin-bottom: 18px;
        box-shadow: 0 16px 36px rgba(13, 110, 253, 0.24);
    }

    .info-line {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #dbeafe;
    }

    .info-line:last-child {
        border-bottom: none;
    }

    .info-line span {
        color: var(--doctor-muted);
        font-weight: 700;
    }

    .info-line strong {
        color: #102a43;
        text-align: right;
    }

    .tip-box {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        background: rgba(248, 251, 255, 0.92);
        border-radius: 22px;
        padding: 17px;
        margin-top: 16px;
        border: 1px solid #dbeafe;
    }

    .tip-box i,
    .note-icon {
        width: 44px;
        height: 44px;
        border-radius: 15px;
        background: #e7f3ff;
        color: var(--doctor-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 21px;
    }

    .empty-state-doctor {
        text-align: center;
        padding: 55px 25px;
    }

    .empty-state-doctor i {
        font-size: 62px;
        color: var(--doctor-primary);
        margin-bottom: 15px;
    }

    .health-note {
        padding: 28px;
    }

    .note-item {
        display: flex;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid #dbeafe;
    }

    .note-item:last-child {
        border-bottom: none;
    }

    @media(max-width: 1200px) {
        .appointment-head {
            display: none;
        }

        .appointment-row {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .label-small {
            display: block;
        }

        .actions-wrap {
            justify-content: flex-start;
        }
    }

    @media(max-width: 768px) {
        .doctor-shell {
            padding: 12px;
            border-radius: 26px;
        }

        .doctor-hero {
            padding: 30px 22px;
            border-radius: 26px;
        }

        .doctor-hero h1 {
            font-size: 31px;
        }

        .panel-header-modern {
            flex-direction: column;
            align-items: flex-start;
        }

        .appointment-row {
            padding: 18px;
        }
    }
</style>

<div class="med-dashboard">
    <div class="doctor-shell">

        {{-- HERO --}}
        <div class="doctor-hero">
            <div class="row align-items-center g-4">
                <div class="col-lg-8 doctor-hero-content">
                    <div class="doctor-badge">
                        <i class="bi bi-shield-check"></i>
                        Espace médecin sécurisé
                    </div>

                    <h1>Bienvenue Dr. {{ auth()->user()->name }}</h1>

                    <p>
                        Gérez votre planning médical, consultez les détails des patients,
                        confirmez les demandes importantes et gardez une vision claire de vos rendez-vous.
                    </p>

                    <div class="doctor-hero-actions">
                        <a href="{{ route('medecin.rendezvous.index') }}" class="btn btn-light btn-hero">
                            <i class="bi bi-calendar2-week"></i>
                            Voir mon planning
                        </a>

                        <a href="{{ route('medecin.rendezvous.index', ['status' => 'pending']) }}" class="btn btn-outline-light btn-hero">
                            <i class="bi bi-hourglass-split"></i>
                            RDV en attente
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 d-none d-lg-block">
                    <div class="hero-panel">
                        <div class="hero-panel-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <h5 class="fw-bold mb-1">Planning médical</h5>
                        <p class="mb-0 small text-white-50">
                            Validation rapide des rendez-vous patients.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATS --}}
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-doctor gradient-blue">
                    <h5>Total RDV</h5>
                    <h2>{{ $totalRendezVous }}</h2>
                    <p>Tous les rendez-vous</p>
                    <i class="bi bi-calendar2-check"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-doctor gradient-green">
                    <h5>Aujourd'hui</h5>
                    <h2>{{ $rendezVousAujourdhui }}</h2>
                    <p>Consultations du jour</p>
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-doctor gradient-orange">
                    <h5>En attente</h5>
                    <h2>{{ $rendezVousEnAttente }}</h2>
                    <p>Demandes à traiter</p>
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-doctor gradient-purple">
                    <h5>Confirmés</h5>
                    <h2>{{ $rendezVousConfirmes }}</h2>
                    <p>Rendez-vous validés</p>
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <a href="{{ route('medecin.rendezvous.index') }}" class="quick-card">
                    <div class="quick-icon">
                        <i class="bi bi-calendar-week"></i>
                    </div>
                    <h5 class="fw-bold">Consulter le planning</h5>
                    <p class="text-muted mb-0">
                        Voir tous les rendez-vous classés par date et statut.
                    </p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('medecin.rendezvous.index', ['status' => 'pending']) }}" class="quick-card warning">
                    <div class="quick-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h5 class="fw-bold">Demandes en attente</h5>
                    <p class="text-muted mb-0">
                        Traiter rapidement les demandes non confirmées.
                    </p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('medecin.rendezvous.index', ['status' => 'confirmed']) }}" class="quick-card success">
                    <div class="quick-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h5 class="fw-bold">Rendez-vous confirmés</h5>
                    <p class="text-muted mb-0">
                        Accéder aux consultations déjà validées.
                    </p>
                </a>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="row g-4 mb-4">
            <div class="col-xl-8">
                <div class="doctor-panel">
                    <div class="panel-header-modern">
                        <div>
                            <h4>
                                <i class="bi bi-calendar-heart text-primary"></i>
                                Prochains rendez-vous
                            </h4>
                            <small class="text-muted">
                                Les dernières demandes à traiter dans votre planning.
                            </small>
                        </div>

                        <a href="{{ route('medecin.rendezvous.index') }}" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                            Voir tout
                        </a>
                    </div>

                    @if($prochainsRendezVous->count() > 0)
                        <div class="appointment-head">
                            <div>Patient</div>
                            <div>Date</div>
                            <div>Heure</div>
                            <div>Statut</div>
                            <div class="text-end">Actions</div>
                        </div>
                    @endif

                    @forelse($prochainsRendezVous as $rdv)
                        <div class="appointment-row">
                            <div class="patient-block">
                                <div class="patient-avatar">
                                    <i class="bi bi-person"></i>
                                </div>

                                <div>
                                    <div class="label-small">Patient</div>
                                    <div class="value-text">{{ $rdv->patient->name }}</div>
                                    <small class="text-muted">{{ $rdv->patient->email }}</small>
                                </div>
                            </div>

                            <div>
                                <div class="label-small">Date</div>
                                <div class="value-text">
                                    <i class="bi bi-calendar-event text-primary"></i>
                                    {{ $rdv->date_rdv }}
                                </div>
                            </div>

                            <div>
                                <div class="label-small">Heure</div>
                                <div class="value-text">
                                    <i class="bi bi-clock text-primary"></i>
                                    {{ substr($rdv->heure_rdv, 0, 5) }}
                                </div>
                            </div>

                            <div>
                                <div class="label-small">Statut</div>

                                @if($rdv->status === 'pending')
                                    <span class="status-badge status-pending">
                                        <i class="bi bi-hourglass-split"></i>
                                        En attente
                                    </span>
                                @elseif($rdv->status === 'confirmed')
                                    <span class="status-badge status-confirmed">
                                        <i class="bi bi-check-circle"></i>
                                        Confirmé
                                    </span>
                                @elseif($rdv->status === 'cancelled')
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

                            <div>
                                <div class="label-small">Actions</div>

                                <div class="actions-wrap">
                                    <a href="{{ route('medecin.rendezvous.show', $rdv) }}"
                                       class="btn btn-sm btn-outline-primary btn-action">
                                        <i class="bi bi-eye"></i>
                                        Détails
                                    </a>

                                    @if($rdv->status === 'pending')
                                        <form method="POST"
                                              action="{{ route('medecin.rendezvous.confirm', $rdv) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button class="btn btn-sm btn-outline-success btn-action">
                                                <i class="bi bi-check-circle"></i>
                                                Confirmer
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('medecin.rendezvous.reject', $rdv) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button class="btn btn-sm btn-outline-danger btn-action">
                                                <i class="bi bi-x-circle"></i>
                                                Refuser
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state-doctor">
                            <i class="bi bi-calendar-x"></i>
                            <h4 class="fw-bold">Aucun rendez-vous</h4>
                            <p class="text-muted">
                                Vous n’avez aucun rendez-vous dans votre planning pour le moment.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- PROFILE --}}
            <div class="col-xl-4">
                <div class="side-card">
                    <div class="doctor-profile-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>

                    <h4 class="fw-bold mb-1">Dr. {{ auth()->user()->name }}</h4>
                    <p class="text-muted mb-3">Profil médecin connecté</p>

                    <div class="info-line">
                        <span>Compte</span>
                        <strong>Médecin</strong>
                    </div>

                    <div class="info-line">
                        <span>Total RDV</span>
                        <strong>{{ $totalRendezVous }}</strong>
                    </div>

                    <div class="info-line">
                        <span>Confirmés</span>
                        <strong>{{ $rendezVousConfirmes }}</strong>
                    </div>

                    <div class="info-line">
                        <span>En attente</span>
                        <strong>{{ $rendezVousEnAttente }}</strong>
                    </div>

                    <div class="tip-box">
                        <i class="bi bi-info-circle"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Conseil</h6>
                            <p class="text-muted mb-0">
                                Vérifiez régulièrement les rendez-vous en attente pour confirmer rapidement les patients.
                            </p>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <a href="{{ route('medecin.rendezvous.index') }}" class="btn btn-primary rounded-pill fw-bold">
                            <i class="bi bi-calendar2-week"></i>
                            Ouvrir le planning
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- REMINDERS --}}
        <div class="health-note">
            <h4 class="fw-bold mb-3">
                <i class="bi bi-clipboard2-pulse text-primary"></i>
                Rappels professionnels
            </h4>

            <div class="row">
                <div class="col-md-4">
                    <div class="note-item">
                        <div class="note-icon">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Confirmer vite</h6>
                            <p class="text-muted mb-0">
                                Traitez les rendez-vous en attente dès que possible.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="note-item">
                        <div class="note-icon">
                            <i class="bi bi-chat-left-text"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Lire le motif</h6>
                            <p class="text-muted mb-0">
                                Consultez le motif avant de valider une demande.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="note-item">
                        <div class="note-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Confidentialité</h6>
                            <p class="text-muted mb-0">
                                Gardez les informations patient strictement confidentielles.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection