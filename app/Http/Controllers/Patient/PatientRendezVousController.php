<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use App\Models\Medecin;
use Illuminate\Http\Request;

class PatientRendezVousController extends Controller
{
    public function index()
    {
        $rendezVous = RendezVous::with(['medecin.user', 'medecin.specialite'])
            ->where('patient_id', auth()->id())
            ->orderByDesc('date_rdv')
            ->orderByDesc('heure_rdv')
            ->paginate(10);

        return view('patient.rendezvous.index', compact('rendezVous'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'medecin_id' => ['required', 'exists:medecins,id'],
            'date_rdv' => ['required', 'date', 'after_or_equal:today'],
            'heure_rdv' => ['required'],
            'motif' => ['nullable', 'string', 'max:1000'],
        ]);

        $exists = RendezVous::where('medecin_id', $request->medecin_id)
            ->where('date_rdv', $request->date_rdv)
            ->where('heure_rdv', $request->heure_rdv)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'heure_rdv' => 'Ce créneau est déjà réservé. Choisissez une autre heure.'
            ])->withInput();
        }

        RendezVous::create([
            'patient_id' => auth()->id(),
            'medecin_id' => $request->medecin_id,
            'date_rdv' => $request->date_rdv,
            'heure_rdv' => $request->heure_rdv,
            'motif' => $request->motif,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('patient.rendezvous.index')
            ->with('success', 'Rendez-vous créé avec succès.');
    }

    public function edit(RendezVous $rendezVous)
    {
        if ($rendezVous->patient_id !== auth()->id()) {
            abort(403);
        }

        $medecins = Medecin::with(['user', 'specialite'])
            ->where('actif', true)
            ->get();

        return view('patient.rendezvous.edit', compact('rendezVous', 'medecins'));
    }

    public function update(Request $request, RendezVous $rendezVous)
    {
        if ($rendezVous->patient_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'medecin_id' => ['required', 'exists:medecins,id'],
            'date_rdv' => ['required', 'date', 'after_or_equal:today'],
            'heure_rdv' => ['required'],
            'motif' => ['nullable', 'string', 'max:1000'],
        ]);

        $exists = RendezVous::where('medecin_id', $request->medecin_id)
            ->where('date_rdv', $request->date_rdv)
            ->where('heure_rdv', $request->heure_rdv)
            ->where('id', '!=', $rendezVous->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'heure_rdv' => 'Ce créneau est déjà réservé. Choisissez une autre heure.'
            ])->withInput();
        }

        $rendezVous->update([
            'medecin_id' => $request->medecin_id,
            'date_rdv' => $request->date_rdv,
            'heure_rdv' => $request->heure_rdv,
            'motif' => $request->motif,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('patient.rendezvous.index')
            ->with('success', 'Rendez-vous modifié avec succès.');
    }

    public function cancel(RendezVous $rendezVous)
    {
        if ($rendezVous->patient_id !== auth()->id()) {
            abort(403);
        }

        $rendezVous->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Rendez-vous annulé avec succès.');
    }
    
}