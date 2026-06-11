<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;

class MedecinDashboardController extends Controller
{
    public function index()
    {
        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            abort(403, 'Profil médecin introuvable.');
        }

        $totalRendezVous = RendezVous::where('medecin_id', $medecin->id)->count();

        $rendezVousAujourdhui = RendezVous::where('medecin_id', $medecin->id)
            ->whereDate('date_rdv', today())
            ->count();

        $rendezVousEnAttente = RendezVous::where('medecin_id', $medecin->id)
            ->where('status', 'pending')
            ->count();

        $rendezVousConfirmes = RendezVous::where('medecin_id', $medecin->id)
            ->where('status', 'confirmed')
            ->count();

        $prochainsRendezVous = RendezVous::with('patient')
            ->where('medecin_id', $medecin->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('date_rdv')
            ->orderBy('heure_rdv')
            ->take(8)
            ->get();

        return view('medecin.dashboard', compact(
            'medecin',
            'totalRendezVous',
            'rendezVousAujourdhui',
            'rendezVousEnAttente',
            'rendezVousConfirmes',
            'prochainsRendezVous'
        ));
    }
}