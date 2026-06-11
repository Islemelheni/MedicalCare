@extends('layouts.app')

@section('title', 'Gestion Utilisateurs')

@section('content')
<style>
    .users-hero {
        background:
            linear-gradient(135deg, rgba(13, 110, 253, 0.95), rgba(0, 188, 212, 0.86)),
            url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1600&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        border-radius: 34px;
        padding: 44px;
        color: white;
        margin-bottom: 28px;
        box-shadow: 0 22px 55px rgba(13, 110, 253, 0.22);
        position: relative;
        overflow: hidden;
    }

    .users-hero::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        right: -75px;
        top: -75px;
    }

    .users-hero-content {
        position: relative;
        z-index: 2;
    }

    .users-hero h1 {
        font-size: 40px;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .filter-panel {
        background: white;
        border-radius: 26px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        padding: 24px;
        margin-bottom: 28px;
    }

    .filter-panel .form-control,
    .filter-panel .form-select {
        height: 54px;
        border-radius: 16px;
        border: 1px solid #d8e3ef;
        font-weight: 700;
    }

    .filter-panel .form-control:focus,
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

    .users-panel {
        background: white;
        border-radius: 30px;
        border: 1px solid #eef4fb;
        box-shadow: 0 14px 38px rgba(15,23,42,0.08);
        overflow: hidden;
    }

    .users-header,
    .user-row {
        display: grid;
        grid-template-columns: 1.5fr 1.7fr 1fr 1fr 1.2fr;
        gap: 16px;
        align-items: center;
    }

    .users-header {
        background: #f8fbff;
        padding: 16px 26px;
        font-size: 13px;
        font-weight: 900;
        color: #102a43;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid #edf2f7;
    }

    .user-row {
        padding: 22px 26px;
        border-bottom: 1px solid #edf2f7;
        transition: 0.2s;
    }

    .user-row:hover {
        background: #f8fbff;
    }

    .user-row:last-child {
        border-bottom: none;
    }

    .user-block {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .user-avatar {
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

    .user-name {
        font-weight: 900;
        color: #102a43;
    }

    .user-sub {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .role-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 30px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 900;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .role-medecin {
        background: #e7f3ff;
        color: #0d6efd;
    }

    .role-patient {
        background: #dcfce7;
        color: #166534;
    }

    .date-box {
        font-weight: 900;
        color: #102a43;
    }

    .btn-action {
        border-radius: 30px;
        font-weight: 800;
        padding: 8px 14px;
    }

    .empty-users {
        text-align: center;
        padding: 55px 25px;
    }

    .empty-users i {
        font-size: 62px;
        color: #0d6efd;
        margin-bottom: 15px;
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

    .modal-user-box {
        background: #f8fbff;
        border: 1px solid #eef4fb;
        border-radius: 20px;
        padding: 16px;
        margin: 18px 0;
    }

    @media(max-width: 1200px) {
        .users-header {
            display: none;
        }

        .user-row {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 768px) {
        .users-hero {
            padding: 32px 24px;
        }

        .users-hero h1 {
            font-size: 31px;
        }
    }
</style>

<div class="users-hero">
    <div class="users-hero-content">
        <h1>Gestion des utilisateurs</h1>
        <p class="mb-0">
            Recherchez, filtrez et gérez les comptes patients et médecins de la plateforme.
        </p>
    </div>
</div>

<div class="filter-panel">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-bold">Recherche</label>
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Nom ou email..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-5">
            <label class="form-label fw-bold">Rôle</label>
            <select name="role" class="form-select">
                <option value="">Tous les rôles</option>
                <option value="patient" @selected(request('role') === 'patient')>Patients</option>
                <option value="medecin" @selected(request('role') === 'medecin')>Médecins</option>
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

<div class="users-panel">
    <div class="users-header">
        <div>Utilisateur</div>
        <div>Email</div>
        <div>Rôle</div>
        <div>Création</div>
        <div>Action</div>
    </div>

    @forelse($users as $user)
        @if($user->role !== 'admin')
            <div class="user-row">
                <div class="user-block">
                    <div class="user-avatar">
                        @if($user->role === 'medecin')
                            <i class="bi bi-person-badge"></i>
                        @else
                            <i class="bi bi-person"></i>
                        @endif
                    </div>

                    <div>
                        <div class="user-name">{{ $user->name }}</div>
                        <div class="user-sub">ID #{{ $user->id }}</div>
                    </div>
                </div>

                <div class="fw-bold text-muted">
                    <i class="bi bi-envelope text-primary"></i>
                    {{ $user->email }}
                </div>

                <div>
                    @if($user->role === 'medecin')
                        <span class="role-pill role-medecin">
                            <i class="bi bi-heart-pulse"></i>
                            Médecin
                        </span>
                    @else
                        <span class="role-pill role-patient">
                            <i class="bi bi-person-heart"></i>
                            Patient
                        </span>
                    @endif
                </div>

                <div class="date-box">
                    <i class="bi bi-calendar-event text-primary"></i>
                    {{ $user->created_at->format('d/m/Y') }}
                </div>

                <div>
                    <button type="button"
                            class="btn btn-sm btn-outline-danger btn-action"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteUserModal{{ $user->id }}">
                        <i class="bi bi-trash"></i>
                        Supprimer
                    </button>
                </div>
            </div>

            {{-- MODAL SUPPRESSION --}}
            <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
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

                            <h4 class="fw-bold mb-2">Supprimer utilisateur</h4>

                            <p class="text-muted mb-0">
                                Voulez-vous vraiment supprimer cet utilisateur ?
                            </p>

                            <div class="modal-user-box">
                                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                                <p class="text-muted mb-2">{{ $user->email }}</p>

                                @if($user->role === 'medecin')
                                    <span class="role-pill role-medecin">
                                        <i class="bi bi-heart-pulse"></i>
                                        Médecin
                                    </span>
                                @else
                                    <span class="role-pill role-patient">
                                        <i class="bi bi-person-heart"></i>
                                        Patient
                                    </span>
                                @endif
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

                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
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
        @endif
    @empty
        <div class="empty-users">
            <i class="bi bi-person-x"></i>
            <h4 class="fw-bold">Aucun utilisateur</h4>
            <p class="text-muted mb-0">
                Aucun compte ne correspond à votre recherche.
            </p>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection