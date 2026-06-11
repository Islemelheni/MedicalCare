@extends('layouts.app')

@section('title', 'Dashboard Patient')

@section('content')
<style>
    .patient-dashboard-wrap {
        padding: 10px 0 30px;
    }

    .patient-dashboard-shell {
        background: linear-gradient(135deg, #eef5fb, #f8fbff);
        border: 1px solid #dbe6f2;
        border-radius: 34px;
        padding: 18px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
    }

    .patient-dashboard-inner {
        background: #f8fbff;
        border: 1px solid #d9e4f0;
        border-radius: 28px;
        padding: 18px;
    }

    .patient-dashboard-grid {
        display: grid;
        grid-template-columns: 95px 1fr;
        min-height: 760px;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #d8e3ef;
        background: #ffffff;
    }

    .patient-sidebar {
        background: #081634;
        padding: 18px 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
    }

    .patient-brand {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: linear-gradient(135deg, #1d4ed8, #0ea5e9);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 6px;
        box-shadow: 0 12px 30px rgba(29, 78, 216, 0.35);
    }

    .patient-side-link {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.72);
        text-decoration: none;
        font-size: 21px;
        transition: .2s ease;
    }

    .patient-side-link:hover,
    .patient-side-link.active {
        background: rgba(255,255,255,0.12);
        color: #ffffff;
    }

    .patient-main {
        padding: 24px;
        background: #f7faff;
    }

    /* NEW WELCOME DESIGN */
    .patient-welcome-card {
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        padding: 32px;
        margin-bottom: 22px;
        color: white;
        background:
            radial-gradient(circle at top right, rgba(255,255,255,0.22), transparent 34%),
            linear-gradient(135deg, #081634, #2563eb 58%, #0ea5e9);
        box-shadow: 0 22px 50px rgba(37, 99, 235, 0.22);
    }

    .patient-welcome-card::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        right: -70px;
        bottom: -90px;
        background: rgba(255,255,255,0.13);
    }

    .patient-welcome-card::before {
        content: "";
        position: absolute;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        left: 42%;
        top: -55px;
        background: rgba(255,255,255,0.10);
    }

    .patient-welcome-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }

    .patient-welcome-text h2 {
        font-size: 38px;
        font-weight: 950;
        margin-bottom: 8px;
    }

    .patient-welcome-text p {
        color: rgba(255,255,255,0.86);
        font-weight: 600;
        margin-bottom: 18px;
        max-width: 760px;
        line-height: 1.7;
    }

    .patient-welcome-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .welcome-btn-primary,
    .welcome-btn-light {
        border-radius: 999px;
        padding: 11px 18px;
        font-weight: 900;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .welcome-btn-primary {
        background: white;
        color: #2563eb;
    }

    .welcome-btn-primary:hover {
        color: #1d4ed8;
        background: #f8fbff;
    }

    .welcome-btn-light {
        background: rgba(255,255,255,0.14);
        color: white;
        border: 1px solid rgba(255,255,255,0.25);
    }

    .welcome-btn-light:hover {
        color: white;
        background: rgba(255,255,255,0.22);
    }

    .patient-welcome-user {
        min-width: 230px;
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.24);
        border-radius: 24px;
        padding: 18px;
        backdrop-filter: blur(10px);
    }

    .patient-welcome-user .avatar {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: white;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 12px;
    }

    .patient-welcome-user strong {
        display: block;
        font-size: 18px;
        font-weight: 950;
    }

    .patient-welcome-user span {
        color: rgba(255,255,255,0.78);
        font-weight: 600;
    }

    .btn-soft-primary {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 14px;
        padding: 10px 16px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-soft-primary:hover {
        background: #1d4ed8;
        color: white;
    }

    .btn-soft-light {
        background: #eef4ff;
        color: #2563eb;
        border: 1px solid #dbe7ff;
        border-radius: 14px;
        padding: 10px 16px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-soft-light:hover {
        background: #e3edff;
        color: #1d4ed8;
    }

    /* AI CARD */
    .ai-card {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border: 1px solid #d8e3ef;
        border-radius: 24px;
        padding: 22px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
        margin-bottom: 18px;
    }

    .ai-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .ai-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ai-icon {
        width: 54px;
        height: 54px;
        border-radius: 18px;
        background: linear-gradient(135deg, #2563eb, #0ea5e9);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        box-shadow: 0 12px 28px rgba(37, 99, 235, 0.25);
        flex-shrink: 0;
    }

    .ai-title h5 {
        margin: 0;
        font-size: 21px;
        font-weight: 900;
        color: #071a35;
    }

    .ai-title p {
        margin: 3px 0 0;
        color: #64748b;
        font-weight: 600;
    }

    .ai-badge {
        background: #eef4ff;
        color: #2563eb;
        border-radius: 999px;
        padding: 8px 13px;
        font-weight: 900;
        font-size: 13px;
    }

    .ai-form textarea {
        border-radius: 18px;
        border: 1px solid #d8e3ef;
        min-height: 105px;
        resize: vertical;
        font-weight: 600;
    }

    .ai-form textarea:focus {
        box-shadow: none;
        border-color: #2563eb;
    }

    .ai-result {
        background: #081634;
        color: white;
        border-radius: 22px;
        padding: 20px;
        margin-top: 18px;
    }

    .ai-result h5 {
        font-weight: 900;
        margin-bottom: 8px;
    }

    .ai-result p {
        color: rgba(255,255,255,0.78);
        font-weight: 600;
    }

    .ai-alert {
        background: #fff7db;
        color: #8a5a00;
        border: none;
        border-radius: 16px;
        font-weight: 700;
        padding: 12px 14px;
    }

    .ai-doctors {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 14px;
    }

    .ai-doctor-card {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.10);
        border-radius: 18px;
        padding: 14px;
    }

    .ai-doctor-card strong {
        display: block;
        color: white;
        font-weight: 900;
    }

    .ai-doctor-card small {
        color: rgba(255,255,255,0.72);
    }

    /* STATS DESIGN */
    .mini-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 22px;
    }

    .mini-stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        padding: 24px;
        min-height: 155px;
        border: 1px solid rgba(216, 227, 239, 0.95);
        background: #ffffff;
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.07);
        transition: 0.25s ease;
    }

    .mini-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 24px 55px rgba(37, 99, 235, 0.13);
    }

    .mini-stat-card::after {
        content: "";
        position: absolute;
        width: 145px;
        height: 145px;
        border-radius: 50%;
        right: -55px;
        top: -55px;
        opacity: 0.18;
    }

    .mini-stat-card.stat-blue::after {
        background: #2563eb;
    }

    .mini-stat-card.stat-orange::after {
        background: #f97316;
    }

    .mini-stat-card.stat-green::after {
        background: #16a34a;
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        position: relative;
        z-index: 2;
    }

    .mini-stat-card .mini-icon {
        width: 54px;
        height: 54px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
    }

    .mini-stat-card .icon-blue {
        background: linear-gradient(135deg, #e7f0ff, #dbeafe);
        color: #2563eb;
    }

    .mini-stat-card .icon-orange {
        background: linear-gradient(135deg, #fff3e8, #ffedd5);
        color: #f97316;
    }

    .mini-stat-card .icon-green {
        background: linear-gradient(135deg, #e8f9ef, #dcfce7);
        color: #16a34a;
    }

    .stat-badge {
        border-radius: 999px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 900;
    }

    .stat-badge.blue {
        background: #e7f0ff;
        color: #2563eb;
    }

    .stat-badge.orange {
        background: #fff3e8;
        color: #f97316;
    }

    .stat-badge.green {
        background: #e8f9ef;
        color: #16a34a;
    }

    .stat-content {
        position: relative;
        z-index: 2;
    }

    .mini-stat-card h3 {
        font-size: 42px;
        line-height: 1;
        font-weight: 950;
        margin-bottom: 8px;
        color: #071a35;
    }

    .mini-stat-card p {
        margin: 0;
        color: #64748b;
        font-weight: 800;
        font-size: 15px;
    }

    .stat-line {
        width: 100%;
        height: 7px;
        border-radius: 999px;
        margin-top: 18px;
        background: #edf4fb;
        overflow: hidden;
        position: relative;
        z-index: 2;
    }

    .stat-line span {
        display: block;
        height: 100%;
        border-radius: 999px;
    }

    .stat-line.blue span {
        width: 70%;
        background: linear-gradient(90deg, #2563eb, #0ea5e9);
    }

    .stat-line.orange span {
        width: 45%;
        background: linear-gradient(90deg, #f97316, #facc15);
    }

    .stat-line.green span {
        width: 55%;
        background: linear-gradient(90deg, #16a34a, #22c55e);
    }

    .patient-content-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .patient-card {
        background: #ffffff;
        border: 1px solid #d8e3ef;
        border-radius: 24px;
        padding: 18px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
        height: 100%;
    }

    .patient-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .patient-card-header h5 {
        margin: 0;
        font-size: 20px;
        font-weight: 900;
        color: #091c38;
    }

    .patient-card-header a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 800;
    }

    .doctor-reco-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .doctor-reco-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px;
        border-radius: 18px;
        background: #f8fbff;
        border: 1px solid #e4edf7;
    }

    .doctor-reco-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .doctor-avatar {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #e8f1ff, #dff7ff);
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .doctor-info h6 {
        margin: 0;
        font-size: 18px;
        font-weight: 900;
        color: #071a35;
    }

    .doctor-info p {
        margin: 2px 0 0;
        color: #6b7b93;
        font-weight: 700;
        font-size: 14px;
    }

    .doctor-price {
        color: #0f172a;
        font-weight: 900;
        margin-top: 4px;
    }

    .doctor-action a {
        border-radius: 14px;
        font-weight: 800;
        padding: 10px 14px;
        white-space: nowrap;
    }

    .appointments-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .appointment-item {
        background: #ffffff;
        border: 1px solid #d8e3ef;
        border-radius: 20px;
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.03);
        flex-wrap: wrap;
    }

    .appointment-left h6 {
        margin: 0;
        font-size: 18px;
        font-weight: 900;
        color: #071a35;
    }

    .appointment-left p {
        margin: 4px 0 0;
        color: #6b7b93;
        font-weight: 700;
    }

    .appointment-right {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .rdv-badge {
        border-radius: 999px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .rdv-pending {
        background: #fff7db;
        color: #9a6700;
    }

    .rdv-confirmed {
        background: #dcfce7;
        color: #166534;
    }

    .rdv-cancelled {
        background: #eceff3;
        color: #475569;
    }

    .rdv-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state-box {
        text-align: center;
        padding: 32px 18px;
        color: #64748b;
    }

    .empty-state-box i {
        font-size: 42px;
        color: #2563eb;
        margin-bottom: 10px;
        display: block;
    }

    @media (max-width: 1200px) {
        .doctor-reco-list {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 992px) {
        .patient-dashboard-grid {
            grid-template-columns: 1fr;
        }

        .patient-sidebar {
            flex-direction: row;
            justify-content: center;
            padding: 14px;
            flex-wrap: wrap;
        }

        .mini-stats-grid {
            grid-template-columns: 1fr;
        }

        .ai-doctors {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .patient-main {
            padding: 16px;
        }

        .patient-welcome-card {
            padding: 24px;
        }

        .patient-welcome-text h2 {
            font-size: 30px;
        }

        .doctor-reco-item,
        .appointment-item {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="patient-dashboard-wrap">
    <div class="patient-dashboard-shell">
        <div class="patient-dashboard-inner">
            <div class="patient-dashboard-grid">

                {{-- SIDEBAR --}}
                <aside class="patient-sidebar">
                    <div class="patient-brand">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>

                    <a href="{{ route('patient.dashboard') }}" class="patient-side-link active" title="Dashboard">
                        <i class="bi bi-grid"></i>
                    </a>

                    <a href="{{ route('patient.medecins.index') }}" class="patient-side-link" title="Médecins">
                        <i class="bi bi-search"></i>
                    </a>

                    <a href="{{ route('patient.rendezvous.index') }}" class="patient-side-link" title="Rendez-vous">
                        <i class="bi bi-calendar2-week"></i>
                    </a>

                    <a href="{{ route('patient.medecins.index') }}" class="patient-side-link" title="Réserver">
                        <i class="bi bi-person-badge"></i>
                    </a>
                </aside>

                {{-- MAIN --}}
                <main class="patient-main">

                    {{-- NEW WELCOME HEADER --}}
                    <div class="patient-welcome-card">
                        <div class="patient-welcome-content">
                            <div class="patient-welcome-text">
                                <h2>Bienvenue, {{ auth()->user()->name }}</h2>
                                <p>
                                    Gérez vos rendez-vous, trouvez un médecin adapté et utilisez l’assistant IA
                                    pour être orienté vers la bonne spécialité médicale.
                                </p>

                                <div class="patient-welcome-actions">
                                    <a href="{{ route('patient.medecins.index') }}" class="welcome-btn-primary">
                                        <i class="bi bi-search"></i>
                                        Trouver un médecin
                                    </a>

                                    <a href="{{ route('patient.rendezvous.index') }}" class="welcome-btn-light">
                                        <i class="bi bi-calendar-check"></i>
                                        Mes rendez-vous
                                    </a>
                                </div>
                            </div>

                            <div class="patient-welcome-user">
                                <div class="avatar">
                                    <i class="bi bi-person-heart"></i>
                                </div>

                                <strong>{{ auth()->user()->name }}</strong>
                                <span>Espace patient sécurisé</span>
                            </div>
                        </div>
                    </div>

                    {{-- IA RECOMMANDATION MEDECIN --}}
                    <div class="ai-card">
                        <div class="ai-card-header">
                            <div class="ai-title">
                                <div class="ai-icon">
                                    <i class="bi bi-robot"></i>
                                </div>

                                <div>
                                    <h5>Trouver le bon médecin avec IA</h5>
                                    <p>Décrivez vos symptômes, l’IA recommande une spécialité et des médecins disponibles.</p>
                                </div>
                            </div>

                            <span class="ai-badge">
                                Assistant IA
                            </span>
                        </div>

                        <form method="POST" action="{{ route('patient.ai.recommend.doctor') }}" class="ai-form">
                            @csrf

                            <div class="mb-3">
                                <textarea name="symptoms"
                                          class="form-control"
                                          placeholder="Exemple : douleur thoracique, essoufflement, fatigue..."
                                          required>{{ old('symptoms') }}</textarea>

                                @error('symptoms')
                                    <small class="text-danger fw-bold">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn-soft-primary">
                                <i class="bi bi-magic"></i>
                                Trouver le bon médecin avec IA
                            </button>
                        </form>

                        @if(session('aiRecommendation'))
                            @php
                                $ai = session('aiRecommendation');
                            @endphp

                            <div class="ai-result">
                                <h5>
                                    <i class="bi bi-stars"></i>
                                    Recommandation IA
                                </h5>

                                <p class="mb-2">
                                    <strong>Symptômes saisis :</strong>
                                    {{ $ai['symptoms'] ?? 'Non indiqué' }}
                                </p>

                                <p class="mb-2">
                                    <strong>Spécialité recommandée :</strong>
                                    {{ $ai['specialite'] ?? 'Médecine générale' }}
                                </p>

                                <p class="mb-3">
                                    {{ $ai['conseil'] ?? 'Cette recommandation est une orientation et ne remplace pas un avis médical.' }}
                                </p>

                                <div class="alert ai-alert mb-3">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    Cette recommandation est seulement une orientation. Elle ne remplace pas un diagnostic médical.
                                </div>

                                @if(isset($ai['medecins']) && $ai['medecins']->count() > 0)
                                    <div class="ai-doctors">
                                        @foreach($ai['medecins'] as $medecin)
                                            <div class="ai-doctor-card">
                                                <strong>Dr. {{ $medecin->user->name }}</strong>
                                                <small>
                                                    {{ $medecin->specialite->nom }}
                                                    • {{ $medecin->prix_consultation }} DT
                                                </small>

                                                <div class="mt-3">
                                                    <a href="{{ route('patient.medecins.show', $medecin) }}"
                                                       class="btn btn-light btn-sm rounded-pill fw-bold">
                                                        Voir profil
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mb-0">
                                        Aucun médecin disponible actuellement pour cette spécialité.
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- STATS --}}
                    <div class="mini-stats-grid">
                        <div class="mini-stat-card stat-blue">
                            <div class="stat-top">
                                <div class="mini-icon icon-blue">
                                    <i class="bi bi-calendar2-check"></i>
                                </div>

                                <span class="stat-badge blue">
                                    Total
                                </span>
                            </div>

                            <div class="stat-content">
                                <h3>{{ $totalRendezVous }}</h3>
                                <p>Total rendez-vous</p>

                                <div class="stat-line blue">
                                    <span></span>
                                </div>
                            </div>
                        </div>

                        <div class="mini-stat-card stat-orange">
                            <div class="stat-top">
                                <div class="mini-icon icon-orange">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>

                                <span class="stat-badge orange">
                                    Pending
                                </span>
                            </div>

                            <div class="stat-content">
                                <h3>{{ $rendezVousEnAttente }}</h3>
                                <p>En attente</p>

                                <div class="stat-line orange">
                                    <span></span>
                                </div>
                            </div>
                        </div>

                        <div class="mini-stat-card stat-green">
                            <div class="stat-top">
                                <div class="mini-icon icon-green">
                                    <i class="bi bi-check-circle"></i>
                                </div>

                                <span class="stat-badge green">
                                    Validés
                                </span>
                            </div>

                            <div class="stat-content">
                                <h3>{{ $rendezVousConfirmes }}</h3>
                                <p>Confirmés</p>

                                <div class="stat-line green">
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- MEDECINS --}}
                    <div class="patient-content-grid">
                        <div class="patient-card">
                            <div class="patient-card-header">
                                <h5>Médecins recommandés</h5>
                                <a href="{{ route('patient.medecins.index') }}">Voir tout</a>
                            </div>

                            <div class="doctor-reco-list">
                                @forelse($medecins->take(4) as $medecin)
                                    <div class="doctor-reco-item">
                                        <div class="doctor-reco-left">
                                            <div class="doctor-avatar">
                                                <i class="bi bi-person-heart"></i>
                                            </div>

                                            <div class="doctor-info">
                                                <h6>Dr. {{ $medecin->user->name }}</h6>
                                                <p>{{ $medecin->specialite->nom ?? 'Médecin' }}</p>
                                                <div class="doctor-price">{{ $medecin->prix_consultation }} DT</div>
                                            </div>
                                        </div>

                                        <div class="doctor-action">
                                            <a href="{{ route('patient.medecins.show', $medecin) }}" class="btn btn-primary">
                                                Voir profil
                                            </a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="empty-state-box">
                                        <i class="bi bi-person-x"></i>
                                        Aucun médecin disponible.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- PROCHAINS RDV --}}
                    <div class="patient-card">
                        <div class="patient-card-header">
                            <h5>Mes prochains rendez-vous</h5>
                            <a href="{{ route('patient.rendezvous.index') }}">Voir tout</a>
                        </div>

                        <div class="appointments-list">
                            @forelse($prochainsRendezVous as $rdv)
                                <div class="appointment-item">
                                    <div class="appointment-left">
                                        <h6>
                                            Dr. {{ $rdv->medecin?->user?->name ?? 'Médecin' }}
                                            @if($rdv->medecin?->specialite?->nom)
                                                — {{ $rdv->medecin->specialite->nom }}
                                            @endif
                                        </h6>

                                        <p>
                                            {{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}
                                            • {{ substr($rdv->heure_rdv, 0, 5) }}

                                            @if($rdv->motif)
                                                • {{ \Illuminate\Support\Str::limit($rdv->motif, 45) }}
                                            @endif
                                        </p>
                                    </div>

                                    <div class="appointment-right">
                                        @if($rdv->status === 'pending')
                                            <span class="rdv-badge rdv-pending">
                                                <i class="bi bi-hourglass-split"></i>
                                                En attente
                                            </span>
                                        @elseif($rdv->status === 'confirmed')
                                            <span class="rdv-badge rdv-confirmed">
                                                <i class="bi bi-check-circle"></i>
                                                Confirmé
                                            </span>
                                        @elseif($rdv->status === 'cancelled')
                                            <span class="rdv-badge rdv-cancelled">
                                                <i class="bi bi-x-circle"></i>
                                                Annulé
                                            </span>
                                        @else
                                            <span class="rdv-badge rdv-rejected">
                                                <i class="bi bi-slash-circle"></i>
                                                Refusé
                                            </span>
                                        @endif

                                        <a href="{{ route('patient.rendezvous.index') }}" class="btn-soft-light">
                                            <i class="bi bi-eye"></i>
                                            Voir
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state-box">
                                    <i class="bi bi-calendar-x"></i>
                                    Aucun rendez-vous trouvé.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </main>

            </div>
        </div>
    </div>
</div>
@endsection