<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Medecin;
use App\Models\RendezVous;
use App\Models\Specialite;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPatients = User::where('role', 'patient')->count();
        $totalMedecins = Medecin::count();
        $totalUsers = User::count();
        $totalSpecialites = Specialite::count();
        $totalRendezVous = RendezVous::count();

        $rendezVousEnAttente = RendezVous::where('status', 'pending')->count();
        $rendezVousConfirmes = RendezVous::where('status', 'confirmed')->count();
        $rendezVousAnnules = RendezVous::where('status', 'cancelled')->count();

        $latestRendezVous = RendezVous::with(['patient', 'medecin.user', 'medecin.specialite'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalPatients',
            'totalMedecins',
            'totalUsers',
            'totalSpecialites',
            'totalRendezVous',
            'rendezVousEnAttente',
            'rendezVousConfirmes',
            'rendezVousAnnules',
            'latestRendezVous'
        ));
    }
}