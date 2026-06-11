@extends('layouts.app')

@section('title', 'Gestion Rendez-vous')

@section('content')
<style>
    .rdv-admin-page {
        min-height: 100vh;
        padding: 18px 0 35px;
        background:
            radial-gradient(circle at 12% 10%, rgba(186, 230, 253, 0.95), transparent 32%),
            radial-gradient(circle at 88% 18%, rgba(147, 197, 253, 0.55), transparent 34%),
            radial-gradient(circle at 50% 100%, rgba(13, 110, 253, 0.08), transparent 35%),
            linear-gradient(135deg, #eaf8ff 0%, #dff3ff 45%, #f8fcff 100%);
    }

    .rdv-admin-shell {
        background: linear-gradient(135deg, rgba(234, 248, 255, 0.88), rgba(223, 243, 255, 0.86));
        border: 1px solid rgba(191, 219, 254, 0.75);
        border-radius: 36px;
        padding: 18px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, 0.08);
        backdrop-filter: blur(16px);
    }

.rdv-admin-hero {
    background:
        radial-gradient(circle at 92% 10%, rgba(255,255,255,0.25), transparent 24%),
        linear-gradient(135deg, rgba(13, 110, 253, 0.68), rgba(0, 188, 212, 0.55)),
        url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1600&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    border-radius: 34px;
    padding: 44px;
    color: white;
    margin-bottom: 28px;
    box-shadow: 0 22px 55px rgba(13, 110, 253, 0.16);
    position: relative;
    overflow: hidden;
}
  .rdv-admin-hero::after {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: rgba(255,255,255,0.18);
    right: -75px;
    top: -75px;
}

    .rdv-admin-hero::before {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: rgba(255,255,255,0.10);
        left: 45%;
        bottom: -90px;
    }

    .rdv-admin-hero-content {
        position: relative;
        z-index: 2;
    }

    .rdv-admin-badge {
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

    .rdv-admin-hero h1 {
        font-size: 40px;
        font-weight: 950;
        margin-bottom: 10px;
        letter-spacing: -1px;
    }

    .rdv-admin-hero p {
        color: rgba(255,255,255,0.90);
        font-size: 16px;
        line-height: 1.7;
        font-weight: 600;
        max-width: 780px;
    }

    .filter-panel {
        background: rgba(255, 255, 255, 0.82);
        border-radius: 26px;
        border: 1px solid rgba(219, 234, 254, 0.95);
        box-shadow: 0 14px 38px rgba(15,23,42,0.06);
        backdrop-filter: blur(12px);
        padding: 24px;
        margin-bottom: 28px;
    }

    .filter-panel .form-select {
        height: 54px;
        border-radius: 16px;
        border: 1px solid #d8e3ef;
        font-weight: 700;
        background-color: rgba(255,255,255,0.92);
    }

    .filter-panel .form-select:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }

    .btn-filter {
        height: 54px;
        border-radius: 16px;
        background: linear-gradient(135deg, #0d6efd, #00bcd4);
        color: white;
        border: none;
        font-weight: 900;
    }

    .btn-filter:hover {
        color: white;
        transform: translateY(-1px);
    }

    .rdv-panel {
        background: rgba(255, 255, 255, 0.82);
        border-radius: 30px;
        border: 1px solid rgba(219, 234, 254, 0.95);
        box-shadow: 0 14px 38px rgba(15,23,42,0.06);
        backdrop-filter: blur(12px);
        overflow: hidden;
    }

    .rdv-header {
        display: grid;
        grid-template-columns: 1.45fr 1.45fr 1fr 1fr 1fr;
        gap: 16px;
        background: linear-gradient(180deg, rgba(248, 251, 255, 0.95), rgba(234, 248, 255, 0.85));
        padding: 16px 26px;
        font-size: 13px;
        font-weight: 900;
        color: #102a43;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid #dbeafe;
    }

    .rdv-row {
        display: grid;
        grid-template-columns: 1.45fr 1.45fr 1fr 1fr 1fr;
        gap: 16px;
        align-items: center;
        padding: 22px 26px;
        border-bottom: 1px solid #dbeafe;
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
        gap: 13px;
    }

    .avatar-box {
        width: 54px;
        height: 54px;
        border-radius: 18px;
        background: linear-gradient(135deg, #e7f3ff, #d9f7ff);
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .person-name {
        font-weight: 900;
        color: #102a43;
    }

    .person-sub {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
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

    .admin-note {
        margin-top: 16px;
        background: rgba(248, 251, 255, 0.92);
        border: 1px solid #dbeafe;
        color: #475569;
        border-radius: 20px;
        padding: 16px 18px;
        font-weight: 700;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .admin-note i {
        color: #0d6efd;
        font-size: 22px;
        margin-top: 1px;
    }

    .empty-rdv {
        text-align: center;
        padding: 55px 25px;
    }

    .empty-rdv i {
        font-size: 62px;
        color: #0d6efd;
        margin-bottom: 15px;
    }

    @media(max-width: 1200px) {
        .rdv-header {
            display: none;
        }

        .rdv-row {
            grid-template-columns: 1fr;
        }

        .mobile-label {
            display: block !important;
        }
    }

    @media(min-width: 1201px) {
        .mobile-label {
            display: none !important;
        }
    }

    @media(max-width: 768px) {
        .rdv-admin-shell {
            padding: 12px;
            border-radius: 26px;
        }

        .rdv-admin-hero {
            padding: 32px 24px;
            border-radius: 26px;
        }

        .rdv-admin-hero h1 {
            font-size: 31px;
        }
    }
</style>

<div class="rdv-admin-page">
    <div class="rdv-admin-shell">

        {{-- HERO --}}
        <div class="rdv-admin-hero">
            <div class="rdv-admin-hero-content">
                <div class="rdv-admin-badge">
                    <i class="bi bi-eye"></i>
                    Supervision administrateur
                </div>

                <h1>Gestion des rendez-vous</h1>

                <p class="mb-0">
                    Consultez toutes les réservations de la plateforme. 
                    La confirmation ou le refus des rendez-vous reste réservé au médecin concerné.
                </p>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="filter-panel">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label class="form-label fw-bold">Filtrer par statut</label>

                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="pending" @selected(request('status') === 'pending')>En attente</option>
                        <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmé</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Annulé</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-filter w-100">
                        <i class="bi bi-funnel"></i>
                        Filtrer
                    </button>
                </div>
            </form>

          
        {{-- TABLE --}}
        <div class="rdv-panel">
            <div class="rdv-header">
                <div>Patient</div>
                <div>Médecin</div>
                <div>Date</div>
                <div>Heure</div>
                <div>Statut</div>
            </div>

            @forelse($rendezVous as $rdv)
                <div class="rdv-row">
                    <div class="person-block">
                        <div class="avatar-box">
                            <i class="bi bi-person"></i>
                        </div>

                        <div>
                            <div class="mobile-label text-muted small fw-bold">Patient</div>
                            <div class="person-name">{{ $rdv->patient->name }}</div>
                            <div class="person-sub">{{ $rdv->patient->email }}</div>
                        </div>
                    </div>

                    <div class="person-block">
                        <div class="avatar-box">
                            <i class="bi bi-person-heart"></i>
                        </div>

                        <div>
                            <div class="mobile-label text-muted small fw-bold">Médecin</div>
                            <div class="person-name">Dr. {{ $rdv->medecin->user->name }}</div>
                            <div class="person-sub">{{ $rdv->medecin->specialite->nom }}</div>
                        </div>
                    </div>

                    <div class="value-text">
                        <div class="mobile-label text-muted small fw-bold">Date</div>
                        <i class="bi bi-calendar-event text-primary"></i>
                        {{ $rdv->date_rdv }}
                    </div>

                    <div class="value-text">
                        <div class="mobile-label text-muted small fw-bold">Heure</div>
                        <i class="bi bi-clock text-primary"></i>
                        {{ substr($rdv->heure_rdv, 0, 5) }}
                    </div>

                    <div>
                        <div class="mobile-label text-muted small fw-bold">Statut</div>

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
                <div class="empty-rdv">
                    <i class="bi bi-calendar-x"></i>

                    <h4 class="fw-bold">Aucun rendez-vous</h4>

                    <p class="text-muted mb-0">
                        Aucun rendez-vous ne correspond au filtre sélectionné.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $rendezVous->links() }}
        </div>

    </div>
</div>
@endsection