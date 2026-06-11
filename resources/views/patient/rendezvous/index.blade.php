@extends('layouts.app')

@section('title', 'Mes rendez-vous')

@section('content')
<style>
    .appointments-hero {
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

    .appointments-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -70px;
        top: -70px;
    }

    .appointments-hero h1 {
        font-weight: 900;
        font-size: 40px;
        margin-bottom: 12px;
        position: relative;
        z-index: 2;
    }

    .appointments-hero p {
        opacity: 0.96;
        max-width: 700px;
        position: relative;
        z-index: 2;
    }

    .btn-new-rdv {
        border-radius: 30px;
        font-weight: 900;
        padding: 12px 24px;
        position: relative;
        z-index: 2;
    }

    .appointment-panel {
        background: white;
        border-radius: 28px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        overflow: hidden;
    }

    .appointment-card {
        padding: 22px 26px;
        border-bottom: 1px solid #edf2f7;
        display: grid;
        grid-template-columns: 1.8fr 1.2fr 1fr 1fr 1.7fr;
        gap: 18px;
        align-items: center;
        transition: 0.2s;
    }

    .appointment-card:hover {
        background: #f8fbff;
    }

    .appointment-card:last-child {
        border-bottom: none;
    }

    .doctor-block {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .doctor-avatar {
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
        font-weight: 800;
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

    .actions-wrap {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-action {
        border-radius: 30px;
        font-weight: 800;
        padding: 8px 15px;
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

    .rdv-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    .summary-box {
        background: white;
        border-radius: 24px;
        padding: 22px;
        box-shadow: 0 12px 35px rgba(15,23,42,0.08);
        border: 1px solid #eef4fb;
    }

    .summary-box i {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e7f3ff;
        color: #0d6efd;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .summary-box h4 {
        font-weight: 900;
        margin-bottom: 3px;
    }

    .modal-cancel-card {
        border: none;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 25px 70px rgba(15, 23, 42, 0.25);
    }

    .modal-cancel-header {
        background: linear-gradient(135deg, #dc3545, #ff6b6b);
        color: white;
        padding: 24px;
        text-align: center;
    }

    .modal-cancel-header h4 {
        margin: 0;
        font-weight: 900;
    }

    .modal-cancel-body {
        padding: 30px;
        text-align: center;
    }

    .cancel-icon {
        width: 74px;
        height: 74px;
        border-radius: 24px;
        background: #fff1f1;
        color: #dc3545;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        margin: 0 auto 18px;
    }

    .cancel-info-box {
        background: #f8fbff;
        border: 1px solid #eef4fb;
        border-radius: 20px;
        padding: 16px;
        margin: 18px 0;
        text-align: left;
    }

    .cancel-info-box p {
        margin-bottom: 8px;
        color: #334155;
        font-weight: 700;
    }

    .cancel-info-box p:last-child {
        margin-bottom: 0;
    }

    @media(max-width: 992px) {
        .appointment-card {
            grid-template-columns: 1fr;
        }

        .actions-wrap {
            justify-content: flex-start;
        }

        .rdv-summary {
            grid-template-columns: 1fr;
        }

        .appointments-hero {
            padding: 32px 24px;
        }

        .appointments-hero h1 {
            font-size: 31px;
        }
    }
</style>

<div class="appointments-hero">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1>Mes rendez-vous</h1>
            <p class="mb-0">
                Consultez vos réservations, suivez leur statut, modifiez ou annulez vos rendez-vous médicaux.
            </p>
        </div>

        <a href="{{ route('patient.medecins.index') }}" class="btn btn-light btn-new-rdv">
            <i class="bi bi-calendar-plus"></i>
            Nouveau rendez-vous
        </a>
    </div>
</div>

<div class="rdv-summary">
    <div class="summary-box">
        <i class="bi bi-calendar2-check"></i>
        <h4>{{ $rendezVous->total() }}</h4>
        <p class="text-muted mb-0">Total affiché</p>
    </div>

    <div class="summary-box">
        <i class="bi bi-shield-check"></i>
        <h4>Espace sécurisé</h4>
        <p class="text-muted mb-0">Gestion privée de vos réservations</p>
    </div>

    <div class="summary-box">
        <i class="bi bi-clock-history"></i>
        <h4>Suivi rapide</h4>
        <p class="text-muted mb-0">Statut visible en temps réel</p>
    </div>
</div>

<div class="appointment-panel">
    @forelse($rendezVous as $rdv)
        <div class="appointment-card">
            <div class="doctor-block">
                <div class="doctor-avatar">
                    <i class="bi bi-person-heart"></i>
                </div>

                <div>
                    <div class="label-small">Médecin</div>
                    <div class="value-text">Dr. {{ $rdv->medecin->user->name }}</div>
                    <small class="text-primary fw-bold">
                        {{ $rdv->medecin->specialite->nom }}
                    </small>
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

            <div class="actions-wrap">
                @if($rdv->status !== 'cancelled')
                    <a href="{{ route('patient.rendezvous.edit', $rdv) }}"
                       class="btn btn-sm btn-outline-primary btn-action">
                        <i class="bi bi-pencil-square"></i>
                        Modifier
                    </a>

                    <button type="button"
                            class="btn btn-sm btn-outline-danger btn-action"
                            data-bs-toggle="modal"
                            data-bs-target="#cancelRdvModal{{ $rdv->id }}">
                        <i class="bi bi-x-circle"></i>
                        Annuler
                    </button>
                @else
                    <span class="text-muted fw-bold">Aucune action</span>
                @endif
            </div>
        </div>

        {{-- MODAL ANNULATION --}}
        @if($rdv->status !== 'cancelled')
            <div class="modal fade" id="cancelRdvModal{{ $rdv->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content modal-cancel-card">

                        <div class="modal-cancel-header">
                            <h4>
                                <i class="bi bi-exclamation-triangle"></i>
                                Confirmation
                            </h4>
                        </div>

                        <div class="modal-cancel-body">
                            <div class="cancel-icon">
                                <i class="bi bi-calendar-x"></i>
                            </div>

                            <h4 class="fw-bold mb-2">Annuler le rendez-vous</h4>

                            <p class="text-muted mb-0">
                                Voulez-vous vraiment annuler ce rendez-vous ?
                            </p>

                            <div class="cancel-info-box">
                                <p>
                                    <strong>Médecin :</strong>
                                    Dr. {{ $rdv->medecin->user->name }}
                                </p>

                                <p>
                                    <strong>Spécialité :</strong>
                                    {{ $rdv->medecin->specialite->nom }}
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
                                Cette action changera le statut du rendez-vous en annulé.
                            </p>

                            <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
                                <button type="button"
                                        class="btn btn-light rounded-pill fw-bold px-4"
                                        data-bs-dismiss="modal">
                                    Retour
                                </button>

                                <form method="POST" action="{{ route('patient.rendezvous.cancel', $rdv) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-danger rounded-pill fw-bold px-4">
                                        Oui, annuler
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endif
    @empty
        <div class="empty-rdv">
            <i class="bi bi-calendar-x"></i>
            <h4 class="fw-bold">Aucun rendez-vous trouvé</h4>
            <p class="text-muted">
                Vous n’avez pas encore réservé de consultation médicale.
            </p>

            <a href="{{ route('patient.medecins.index') }}" class="btn btn-primary rounded-pill fw-bold px-4">
                Réserver maintenant
            </a>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $rendezVous->links() }}
</div>
@endsection