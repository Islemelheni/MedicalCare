<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\RendezVous;

class PatientDashboardController extends Controller
{
    public function index()
    {
        $patientId = auth()->id();

        $totalRendezVous = RendezVous::where('patient_id', $patientId)->count();

        $rendezVousEnAttente = RendezVous::where('patient_id', $patientId)
            ->where('status', 'pending')
            ->count();

        $rendezVousConfirmes = RendezVous::where('patient_id', $patientId)
            ->where('status', 'confirmed')
            ->count();

        $prochainsRendezVous = RendezVous::with(['medecin.user', 'medecin.specialite'])
            ->where('patient_id', $patientId)
            ->where('status', '!=', 'cancelled')
            ->orderBy('date_rdv')
            ->orderBy('heure_rdv')
            ->take(5)
            ->get();

        $medecins = Medecin::with(['user', 'specialite'])
            ->where('actif', true)
            ->take(6)
            ->get();

        return view('patient.dashboard', compact(
            'totalRendezVous',
            'rendezVousEnAttente',
            'rendezVousConfirmes',
            'prochainsRendezVous',
            'medecins'
        ));
    }
}