<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class MedecinRendezVousController extends Controller
{
    private function currentMedecin()
    {
        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            abort(403, 'Profil médecin introuvable.');
        }

        return $medecin;
    }

    public function index(Request $request)
    {
        $medecin = $this->currentMedecin();

        $rendezVous = RendezVous::with('patient')
            ->where('medecin_id', $medecin->id)
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->orderBy('date_rdv')
            ->orderBy('heure_rdv')
            ->paginate(10);

        return view('medecin.rendezvous.index', compact('rendezVous'));
    }

    public function show(RendezVous $rendezVous)
    {
        $medecin = $this->currentMedecin();

        if ($rendezVous->medecin_id !== $medecin->id) {
            abort(403);
        }

        $rendezVous->load('patient');

        return view('medecin.rendezvous.show', compact('rendezVous'));
    }

    public function confirm(RendezVous $rendezVous)
    {
        $medecin = $this->currentMedecin();

        if ($rendezVous->medecin_id !== $medecin->id) {
            abort(403);
        }

        $rendezVous->update([
            'status' => 'confirmed',
        ]);

        return back()->with('success', 'Rendez-vous confirmé avec succès.');
    }

    public function reject(RendezVous $rendezVous)
    {
        $medecin = $this->currentMedecin();

        if ($rendezVous->medecin_id !== $medecin->id) {
            abort(403);
        }

        $rendezVous->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Rendez-vous refusé avec succès.');
    }
    public function destroy(RendezVous $rendezVous)
{
    // Security: médecin only deletes his own rendez-vous
    if ($rendezVous->medecin->user_id !== auth()->id()) {
        abort(403);
    }

    $rendezVous->delete();

    return redirect()
        ->route('medecin.rendezvous.index')
        ->with('success', 'Rendez-vous supprimé avec succès.');
}
}