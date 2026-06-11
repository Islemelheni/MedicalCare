@extends('layouts.app')

@section('title', 'Gestion Médecins')

@section('content')
<style>
    .page-hero {
    background:
        radial-gradient(circle at 92% 10%, rgba(255,255,255,0.22), transparent 24%),
        linear-gradient(135deg, rgba(13, 110, 253, 0.78), rgba(0, 188, 212, 0.62)),
        url('https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=1600&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    border-radius: 34px;
    padding: 42px;
    color: white;
    margin-bottom: 28px;
    box-shadow: 0 22px 55px rgba(13, 110, 253, 0.18);
    position: relative;
    overflow: hidden;
}
    .page-hero::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -75px;
        top: -75px;
    }

    .page-hero-content {
        position: relative;
        z-index: 2;
    }

    .page-hero h1 {
        font-size: 40px;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .btn-hero {
        border-radius: 30px;
        font-weight: 900;
        padding: 12px 24px;
    }

    .doctor-panel {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        overflow: hidden;
    }

    .doctor-row {
        display: grid;
        grid-template-columns: 1.5fr 1.4fr 1.1fr 1fr 0.8fr 0.8fr 1.4fr;
        gap: 16px;
        align-items: center;
        padding: 22px 26px;
        border-bottom: 1px solid #edf2f7;
        transition: 0.2s;
    }

    .doctor-row:hover {
        background: #f8fbff;
    }

    .doctor-row:last-child {
        border-bottom: none;
    }

    .doctor-header {
        background: #f8fbff;
        font-weight: 900;
        color: #102a43;
        padding: 16px 26px;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .doctor-profile {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .doctor-avatar {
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

    .doctor-name {
        font-weight: 900;
        color: #102a43;
    }

    .speciality-pill {
        background: #e7f3ff;
        color: #0d6efd;
        padding: 8px 14px;
        border-radius: 30px;
        font-weight: 900;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-active {
        background: #dcfce7;
        color: #166534;
        padding: 8px 14px;
        border-radius: 30px;
        font-weight: 900;
        font-size: 13px;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
        padding: 8px 14px;
        border-radius: 30px;
        font-weight: 900;
        font-size: 13px;
    }

    .btn-action {
        border-radius: 30px;
        font-weight: 800;
        padding: 8px 14px;
    }

    .actions-wrap {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .empty-box {
        text-align: center;
        padding: 55px 25px;
    }

    .empty-box i {
        font-size: 60px;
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

    .modal-medecin-box {
        background: #f8fbff;
        border: 1px solid #eef4fb;
        border-radius: 20px;
        padding: 16px;
        margin: 18px 0;
        text-align: left;
    }

    .modal-medecin-box p {
        margin-bottom: 8px;
    }

    .modal-medecin-box p:last-child {
        margin-bottom: 0;
    }

    @media(max-width: 1200px) {
        .doctor-header {
            display: none;
        }

        .doctor-row {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 768px) {
        .page-hero {
            padding: 32px 24px;
        }

        .page-hero h1 {
            font-size: 31px;
        }
    }
</style>

<div class="page-hero">
    <div class="page-hero-content d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1>Gestion des médecins</h1>
           
        </div>

        <a href="{{ route('admin.medecins.create') }}" class="btn btn-light btn-hero">
            <i class="bi bi-person-plus"></i>
            Ajouter médecin
        </a>
    </div>
</div>

<div class="doctor-panel">
    <div class="doctor-row doctor-header">
        <div>Nom</div>
        <div>Email</div>
        <div>Spécialité</div>
        <div>Téléphone</div>
        <div>Prix</div>
        <div>Actif</div>
        <div>Actions</div>
    </div>

    @forelse($medecins as $medecin)
        <div class="doctor-row">
            <div class="doctor-profile">
                <div class="doctor-avatar">
                    <i class="bi bi-person-heart"></i>
                </div>

                <div>
                    <div class="doctor-name">Dr. {{ $medecin->user->name }}</div>
                    <small class="text-muted">Médecin</small>
                </div>
            </div>

            <div class="text-muted fw-bold">
                {{ $medecin->user->email }}
            </div>

            <div>
                <span class="speciality-pill">
                    <i class="bi bi-heart-pulse"></i>
                    {{ $medecin->specialite->nom }}
                </span>
            </div>

            <div class="fw-bold">
                {{ $medecin->telephone ?? '-' }}
            </div>

            <div class="fw-bold text-primary">
                {{ $medecin->prix_consultation }} DT
            </div>

            <div>
                @if($medecin->actif)
                    <span class="status-active">
                        <i class="bi bi-check-circle"></i>
                        Oui
                    </span>
                @else
                    <span class="status-inactive">
                        <i class="bi bi-x-circle"></i>
                        Non
                    </span>
                @endif
            </div>

            <div class="actions-wrap">
                <a href="{{ route('admin.medecins.edit', $medecin) }}"
                   class="btn btn-sm btn-outline-primary btn-action">
                    <i class="bi bi-pencil-square"></i>
                    Modifier
                </a>

                <button type="button"
                        class="btn btn-sm btn-outline-danger btn-action"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteMedecinModal{{ $medecin->id }}">
                    <i class="bi bi-trash"></i>
                    Supprimer
                </button>
            </div>
        </div>

        {{-- MODAL SUPPRESSION --}}
        <div class="modal fade" id="deleteMedecinModal{{ $medecin->id }}" tabindex="-1" aria-hidden="true">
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

                        <h4 class="fw-bold mb-2">Supprimer médecin</h4>

                        <p class="text-muted mb-0">
                            Voulez-vous vraiment supprimer ce médecin ?
                        </p>

                        <div class="modal-medecin-box">
                            <p>
                                <strong>Nom :</strong>
                                Dr. {{ $medecin->user->name }}
                            </p>

                            <p>
                                <strong>Email :</strong>
                                {{ $medecin->user->email }}
                            </p>

                            <p>
                                <strong>Spécialité :</strong>
                                {{ $medecin->specialite->nom }}
                            </p>

                            <p>
                                <strong>Téléphone :</strong>
                                {{ $medecin->telephone ?? '-' }}
                            </p>

                            <p>
                                <strong>Prix :</strong>
                                {{ $medecin->prix_consultation }} DT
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

                            <form method="POST" action="{{ route('admin.medecins.destroy', $medecin) }}">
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
        <div class="empty-box">
            <i class="bi bi-person-x"></i>
            <h4 class="fw-bold">Aucun médecin</h4>
            <p class="text-muted">
                Aucun médecin n’a encore été ajouté.
            </p>
            <a href="{{ route('admin.medecins.create') }}" class="btn btn-primary rounded-pill fw-bold px-4">
                Ajouter un médecin
            </a>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $medecins->links() }}
</div>
@endsection