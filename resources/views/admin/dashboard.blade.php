@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<style>
    :root {
        --admin-primary: #0d6efd;
        --admin-cyan: #00bcd4;
        --admin-dark: #102a43;
        --admin-muted: #64748b;
        --admin-border: #dbeafe;
        --admin-blue: #2563eb;
        --admin-green: #16a34a;
        --admin-orange: #f97316;
        --admin-purple: #7c3aed;
        --admin-red: #dc2626;
    }

    .admin-dashboard-bg {
        min-height: 100vh;
        padding: 18px 0 35px;
        background:
            radial-gradient(circle at 12% 10%, rgba(186, 230, 253, 0.95), transparent 32%),
            radial-gradient(circle at 88% 18%, rgba(147, 197, 253, 0.55), transparent 34%),
            radial-gradient(circle at 50% 100%, rgba(13, 110, 253, 0.08), transparent 35%),
            linear-gradient(135deg, #eaf8ff 0%, #dff3ff 45%, #f8fcff 100%);
    }

    .admin-shell {
        background: linear-gradient(135deg, rgba(234, 248, 255, 0.88), rgba(223, 243, 255, 0.86));
        border: 1px solid rgba(191, 219, 254, 0.75);
        border-radius: 36px;
        padding: 18px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, 0.08);
        backdrop-filter: blur(16px);
    }

    .admin-hero {
        background:
            radial-gradient(circle at 92% 10%, rgba(255,255,255,0.22), transparent 24%),
            linear-gradient(135deg, rgba(8, 22, 52, 0.90), rgba(13, 110, 253, 0.78), rgba(0, 188, 212, 0.62)),
            url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1600&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        border-radius: 36px;
        padding: 48px;
        color: white;
        margin-bottom: 28px;
        box-shadow: 0 24px 60px rgba(13, 110, 253, 0.25);
        position: relative;
        overflow: hidden;
    }

    .admin-hero::after {
        content: "";
        position: absolute;
        width: 270px;
        height: 270px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -85px;
        bottom: -105px;
    }

    .admin-hero::before {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255,255,255,0.10);
        left: 45%;
        top: -90px;
    }

    .admin-hero-content {
        position: relative;
        z-index: 2;
    }

    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.25);
        padding: 9px 16px;
        border-radius: 30px;
        font-weight: 900;
        margin-bottom: 16px;
        backdrop-filter: blur(12px);
    }

    .admin-hero h1 {
        font-size: 42px;
        font-weight: 950;
        margin-bottom: 12px;
        letter-spacing: -1px;
    }

    .admin-hero p {
        max-width: 760px;
        color: rgba(255,255,255,0.90);
        font-size: 17px;
        line-height: 1.7;
        font-weight: 600;
    }

    .hero-panel {
        position: relative;
        z-index: 2;
        background: rgba(255,255,255,0.16);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 30px;
        padding: 26px;
        backdrop-filter: blur(10px);
        text-align: center;
    }

    .hero-panel i {
        font-size: 86px;
        opacity: 0.95;
    }

    .btn-hero {
        border-radius: 30px;
        font-weight: 900;
        padding: 12px 24px;
    }

    /* CLEAN ADMIN STATS - LIGHT BLUE DESIGN */
    .stat-admin {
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

    .stat-admin:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 48px rgba(13, 110, 253, 0.13);
    }

    .stat-admin::after {
        content: "";
        position: absolute;
        width: 120px;
        height: 120px;
        right: -45px;
        top: -45px;
        border-radius: 50%;
        opacity: 0.12;
    }

    .stat-admin h5 {
        position: relative;
        z-index: 2;
        font-size: 14px;
        color: #64748b;
        margin-bottom: 12px;
        font-weight: 900;
    }

    .stat-admin h2 {
        position: relative;
        z-index: 2;
        font-size: 44px;
        line-height: 1;
        font-weight: 950;
        margin: 0;
    }

    .stat-admin i {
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

    .gradient-blue h2 {
        color: #2563eb;
    }

    .gradient-blue i {
        background: #e7f0ff;
        color: #2563eb;
    }

    .gradient-blue::after {
        background: #2563eb;
    }

    .gradient-green h2 {
        color: #16a34a;
    }

    .gradient-green i {
        background: #dcfce7;
        color: #16a34a;
    }

    .gradient-green::after {
        background: #16a34a;
    }

    .gradient-orange h2 {
        color: #f97316;
    }

    .gradient-orange i {
        background: #fff4d6;
        color: #f97316;
    }

    .gradient-orange::after {
        background: #f97316;
    }

    .gradient-purple h2 {
        color: #7c3aed;
    }

    .gradient-purple i {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .gradient-purple::after {
        background: #7c3aed;
    }

    .quick-card {
        background: rgba(255, 255, 255, 0.82);
        border-radius: 26px;
        padding: 24px;
        border: 1px solid rgba(219, 234, 254, 0.95);
        box-shadow: 0 14px 38px rgba(15,23,42,0.06);
        backdrop-filter: blur(12px);
        height: 100%;
        text-decoration: none;
        color: #102a43;
        transition: 0.25s;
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
        box-shadow: 0 24px 55px rgba(13,110,253,0.15);
        color: #0d6efd;
    }

    .quick-icon {
        width: 60px;
        height: 60px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e7f3ff;
        color: #0d6efd;
        font-size: 28px;
        margin-bottom: 15px;
        position: relative;
        z-index: 2;
    }

    .quick-card.green .quick-icon {
        background: #dcfce7;
        color: #166534;
    }

    .quick-card.orange .quick-icon {
        background: #fff4d6;
        color: #9a6700;
    }

    .quick-card.purple .quick-icon {
        background: #f3e8ff;
        color: #6f42c1;
    }

    .quick-card h5,
    .quick-card h3,
    .quick-card p {
        position: relative;
        z-index: 2;
    }

    .admin-panel,
    .side-card {
        background: rgba(255, 255, 255, 0.82);
        border-radius: 30px;
        border: 1px solid rgba(219, 234, 254, 0.95);
        box-shadow: 0 14px 38px rgba(15,23,42,0.06);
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
        font-weight: 900;
        color: #102a43;
    }

    .rdv-row {
        padding: 22px 28px;
        border-bottom: 1px solid #dbeafe;
        display: grid;
        grid-template-columns: 1.35fr 1.35fr 1fr 1fr 1fr;
        gap: 18px;
        align-items: center;
        transition: 0.2s;
    }

    .rdv-row:hover {
        background: rgba(234, 248, 255, 0.72);
    }

    .rdv-row:last-child {
        border-bottom: none;
    }

    .person-block {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .person-avatar {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: linear-gradient(135deg, #e7f3ff, #d9f7ff);
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }

    .label-small {
        color: #64748b;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 4px;
    }

    .value-text {
        font-weight: 900;
        color: #102a43;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 30px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 900;
        white-space: nowrap;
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

    .side-card {
        padding: 28px;
    }

    .admin-profile-icon {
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
        color: #64748b;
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
        border: 1px solid #dbeafe;
        border-radius: 22px;
        padding: 17px;
        margin-top: 16px;
    }

    .tip-box i {
        width: 44px;
        height: 44px;
        border-radius: 15px;
        background: #e7f3ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 21px;
    }

    .empty-state-admin {
        text-align: center;
        padding: 55px 25px;
    }

    .empty-state-admin i {
        font-size: 62px;
        color: #0d6efd;
        margin-bottom: 15px;
    }

    @media(max-width: 1200px) {
        .rdv-row {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 768px) {
        .admin-shell {
            padding: 12px;
            border-radius: 26px;
        }

        .admin-hero {
            padding: 32px 24px;
            border-radius: 26px;
        }

        .admin-hero h1 {
            font-size: 31px;
        }

        .panel-header-modern {
            flex-direction: column;
            align-items: flex-start;
        }

        .rdv-row {
            padding: 18px;
        }
    }
</style>

<div class="admin-dashboard-bg">
    <div class="admin-shell">

        {{-- HERO --}}
        <div class="admin-hero">
            <div class="row align-items-center g-4">
                <div class="col-lg-8 admin-hero-content">
                    <div class="admin-badge">
                        <i class="bi bi-shield-lock"></i>
                        Espace administrateur
                    </div>

                    <h1>Dashboard Administrateur</h1>

                   

                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.rendezvous.index') }}" class="btn btn-light btn-hero">
                            <i class="bi bi-calendar-check"></i>
                            Gérer les rendez-vous
                        </a>

                        <a href="{{ route('admin.medecins.index') }}" class="btn btn-outline-light btn-hero">
                            <i class="bi bi-person-badge"></i>
                            Gérer les médecins
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 d-none d-lg-block">
                    <div class="hero-panel">
                        <i class="bi bi-hospital"></i>
                        <h5 class="fw-bold mt-3 mb-1">Contrôle global</h5>
                        <p class="mb-0 small">Gestion centralisée de la plateforme médicale.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATS --}}
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-admin gradient-blue">
                    <h5>Patients</h5>
                    <h2>{{ $totalPatients }}</h2>
                    <i class="bi bi-people"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-admin gradient-green">
                    <h5>Médecins</h5>
                    <h2>{{ $totalMedecins }}</h2>
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-admin gradient-orange">
                    <h5>Rendez-vous</h5>
                    <h2>{{ $totalRendezVous }}</h2>
                    <i class="bi bi-calendar2-check"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-admin gradient-purple">
                    <h5>Utilisateurs</h5>
                    <h2>{{ $totalUsers }}</h2>
                    <i class="bi bi-person-gear"></i>
                </div>
            </div>
        </div>

        {{-- QUICK CARDS --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <a href="{{ route('admin.rendezvous.index', ['status' => 'pending']) }}" class="quick-card orange">
                    <div class="quick-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h5 class="fw-bold">Rendez-vous en attente</h5>
                    <h3 class="fw-bold text-warning">{{ $rendezVousEnAttente }}</h3>
                    <p class="text-muted mb-0">
                        Consulter les réservations non encore confirmées.
                    </p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('admin.rendezvous.index', ['status' => 'confirmed']) }}" class="quick-card green">
                    <div class="quick-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h5 class="fw-bold">Rendez-vous confirmés</h5>
                    <h3 class="fw-bold text-success">{{ $rendezVousConfirmes }}</h3>
                    <p class="text-muted mb-0">
                        Voir les consultations confirmées sur la plateforme.
                    </p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('admin.rendezvous.index', ['status' => 'cancelled']) }}" class="quick-card purple">
                    <div class="quick-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <h5 class="fw-bold">Rendez-vous annulés</h5>
                    <h3 class="fw-bold text-danger">{{ $rendezVousAnnules }}</h3>
                    <p class="text-muted mb-0">
                        Analyser les réservations annulées par les utilisateurs.
                    </p>
                </a>
            </div>
        </div>

        {{-- MAIN --}}
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="admin-panel">
                    <div class="panel-header-modern">
                        <div>
                            <h4>
                                <i class="bi bi-calendar-heart text-primary"></i>
                                Derniers rendez-vous
                            </h4>
                            <small class="text-muted">
                                Les dernières activités de réservation sur la plateforme.
                            </small>
                        </div>

                        <a href="{{ route('admin.rendezvous.index') }}" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                            Voir tout
                        </a>
                    </div>

                    @forelse($latestRendezVous as $rdv)
                        <div class="rdv-row">
                            <div class="person-block">
                                <div class="person-avatar">
                                    <i class="bi bi-person"></i>
                                </div>

                                <div>
                                    <div class="label-small">Patient</div>
                                    <div class="value-text">{{ $rdv->patient->name }}</div>
                                </div>
                            </div>

                            <div class="person-block">
                                <div class="person-avatar">
                                    <i class="bi bi-person-heart"></i>
                                </div>

                                <div>
                                    <div class="label-small">Médecin</div>
                                    <div class="value-text">Dr. {{ $rdv->medecin->user->name }}</div>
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
                        </div>
                    @empty
                        <div class="empty-state-admin">
                            <i class="bi bi-calendar-x"></i>
                            <h4 class="fw-bold">Aucun rendez-vous</h4>
                            <p class="text-muted">
                                Aucun rendez-vous n’a encore été créé dans la plateforme.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-xl-4">
                <div class="side-card">
                    <div class="admin-profile-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>

                    <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                    <p class="text-muted mb-3">Administrateur connecté</p>

                    <div class="info-line">
                        <span>Compte</span>
                        <strong>Admin</strong>
                    </div>

                    <div class="info-line">
                        <span>Patients</span>
                        <strong>{{ $totalPatients }}</strong>
                    </div>

                    <div class="info-line">
                        <span>Médecins</span>
                        <strong>{{ $totalMedecins }}</strong>
                    </div>

                    <div class="info-line">
                        <span>Spécialités</span>
                        <strong>{{ $totalSpecialites }}</strong>
                    </div>

                    <div class="info-line">
                        <span>Utilisateurs</span>
                        <strong>{{ $totalUsers }}</strong>
                    </div>

                    <div class="tip-box">
                        <i class="bi bi-info-circle"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Conseil admin</h6>
                            <p class="text-muted mb-0">
                                Vérifiez régulièrement les médecins actifs et les rendez-vous en attente.
                            </p>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('admin.medecins.create') }}" class="btn btn-primary rounded-pill fw-bold">
                            Ajouter médecin
                        </a>

                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary rounded-pill fw-bold">
                            Gérer utilisateurs
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection