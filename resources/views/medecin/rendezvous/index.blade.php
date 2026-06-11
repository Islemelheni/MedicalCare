@extends('layouts.app')

@section('title', 'Planning Médecin')

@section('content')
<style>
    .planning-hero {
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

    .planning-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -70px;
        top: -70px;
    }

    .planning-hero h1,
    .planning-hero p {
        position: relative;
        z-index: 2;
    }

    .planning-hero h1 {
        font-weight: 900;
        font-size: 40px;
        margin-bottom: 12px;
    }

    .filter-card {
        background: white;
        border-radius: 26px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        padding: 24px;
        margin-bottom: 28px;
    }

    .filter-card .form-select {
        height: 54px;
        border-radius: 16px;
        border: 1px solid #d8e3ef;
        font-weight: 700;
    }

    .filter-card .form-select:focus {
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

    .planning-panel {
        background: white;
        border-radius: 28px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        overflow: hidden;
    }

    .planning-row {
        padding: 22px 26px;
        border-bottom: 1px solid #edf2f7;
        display: grid;
        grid-template-columns: 1.6fr 1fr 1fr 1.4fr 1fr 2fr;
        gap: 18px;
        align-items: center;
        transition: 0.2s;
    }

    .planning-row:hover {
        background: #f8fbff;
    }

    .planning-row:last-child {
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
        color: #0d6efd;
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
    }

    .value-text {
        font-weight: 900;
        color: #102a43;
    }

    .motif-text {
        color: #64748b;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 900;
        white-space: nowrap;
        min-width: 110px;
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

    .actions-wrap {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-action {
        border-radius: 30px;
        font-weight: 800;
        padding: 8px 14px;
    }

    .empty-planning {
        text-align: center;
        padding: 55px 25px;
    }

    .empty-planning i {
        font-size: 62px;
        color: #0d6efd;
        margin-bottom: 15px;
    }

    .modal-delete-card {
        border: none;
        border-radius: 28px;
        box-shadow: 0 25px 70px rgba(15, 23, 42, 0.25);
        overflow: hidden;
    }

    .modal-delete-header {
        background: linear-gradient(135deg, #dc3545, #ff6b6b);
        color: white;
        padding: 24px;
        text-align: center;
    }

    .modal-delete-header h4 {
        margin: 0;
        font-weight: 900;
    }

    .modal-delete-body {
        padding: 30px;
        text-align: center;
    }

    .delete-modal-icon {
        width: 74px;
        height: 74px;
        border-radius: 24px;
        background: #fff1f1;
        color: #dc3545;
        font-size: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
    }

    .modal-rdv-box {
        background: #f8fbff;
        border: 1px solid #eef4fb;
        border-radius: 20px;
        padding: 16px;
        margin: 18px 0;
        text-align: left;
    }

    .modal-rdv-box p {
        margin-bottom: 8px;
    }

    .modal-rdv-box p:last-child {
        margin-bottom: 0;
    }

    @media(max-width: 1200px) {
        .planning-row {
            grid-template-columns: 1fr;
        }

        .actions-wrap {
            justify-content: flex-start;
        }
    }

    @media(max-width: 768px) {
        .planning-hero {
            padding: 32px 24px;
        }

        .planning-hero h1 {
            font-size: 31px;
        }
    }
</style>

<div class="planning-hero">
    <h1>Mon planning</h1>
    <p class="mb-0">
        Consultez les rendez-vous avec vos patients, vérifiez les détails et gérez les demandes en attente.
    </p>
</div>

<div class="filter-card">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-10">
            <label class="form-label fw-bold">Filtrer par statut</label>
            <select name="status" class="form-select">
                <option value="">Tous les statuts</option>
                <option value="pending" @selected(request('status') === 'pending')>En attente</option>
                <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmé</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Annulé</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Refusé</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-filter w-100">
                <i class="bi bi-funnel"></i>
                Filtrer
            </button>
        </div>
    </form>
</div>

<div class="planning-panel">
    @forelse($rendezVous as $rdv)
        <div class="planning-row">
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
                <div class="label-small">Motif</div>
                <div class="motif-text">
                    {{ \Illuminate\Support\Str::limit($rdv->motif ?? 'Aucun motif', 45) }}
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

                <button type="button"
                        class="btn btn-sm btn-outline-danger btn-action"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteRdvModal{{ $rdv->id }}">
                    <i class="bi bi-trash"></i>
                    Supprimer
                </button>
            </div>
        </div>

        {{-- MODAL SUPPRESSION --}}
        <div class="modal fade" id="deleteRdvModal{{ $rdv->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content modal-delete-card">

                    <div class="modal-delete-header">
                        <h4>
                            <i class="bi bi-exclamation-triangle"></i>
                            Confirmation
                        </h4>
                    </div>

                    <div class="modal-delete-body">
                        <div class="delete-modal-icon">
                            <i class="bi bi-trash"></i>
                        </div>

                        <h4 class="fw-bold mb-2">Supprimer rendez-vous</h4>

                        <p class="text-muted mb-0">
                            Voulez-vous vraiment supprimer ce rendez-vous ?
                        </p>

                        <div class="modal-rdv-box">
                            <p>
                                <strong>Patient :</strong>
                                {{ $rdv->patient->name }}
                            </p>

                            <p>
                                <strong>Email :</strong>
                                {{ $rdv->patient->email }}
                            </p>

                            <p>
                                <strong>Date :</strong>
                                {{ $rdv->date_rdv }} à {{ substr($rdv->heure_rdv, 0, 5) }}
                            </p>

                            <p>
                                <strong>Motif :</strong>
                                {{ $rdv->motif ?? 'Aucun motif' }}
                            </p>
                        </div>

                        <p class="text-danger fw-bold small">
                            Cette action est irréversible.
                        </p>

                        <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
                            <button type="button"
                                    class="btn btn-light rounded-pill fw-bold px-4"
                                    data-bs-dismiss="modal">
                                Annuler
                            </button>

                            <form method="POST" action="{{ route('medecin.rendezvous.destroy', $rdv) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger rounded-pill fw-bold px-4">
                                    Oui, supprimer
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="empty-planning">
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
@endsection