<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class AdminRendezVousController extends Controller
{
    public function index(Request $request)
    {
        $rendezVous = RendezVous::with(['patient', 'medecin.user', 'medecin.specialite'])
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.rendezvous.index', compact('rendezVous'));
    }

    public function updateStatus(Request $request, RendezVous $rendezVous)
    {
        $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled,rejected'],
        ]);

        $rendezVous->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Statut du rendez-vous modifié avec succès.');
    }

    public function destroy(RendezVous $rendezVous)
    {
        $rendezVous->delete();

        return back()->with('success', 'Rendez-vous supprimé avec succès.');
    }
}